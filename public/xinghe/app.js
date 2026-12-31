const modal = document.getElementById('modalBackdrop');
const dashboardPanels = document.getElementById('dashboardPanels');
const receivingView = document.getElementById('receivingView');
const qualityView = document.getElementById('qualityView');
const palletLocationView = document.getElementById('palletLocationView');
const inventoryOperationsView = document.getElementById('inventoryOperationsView');
document.getElementById('createBtn').addEventListener('click', () => modal.classList.add('open'));
document.getElementById('closeModal').addEventListener('click', () => modal.classList.remove('open'));
modal.addEventListener('click', (event) => { if (event.target === modal) modal.classList.remove('open'); });

let batchHistory = new Map();
// 接入 AureusERP：同源接口，复用后台登录态（session + CSRF），不再单独连 Java 后端
let apiBaseUrl = '/xinghe/api/v1';
let apiAuthorization = 'session';
let serverPreview = null;
let previewTimer;
let previewSequence = 0;
let confirmedLabelLoaded = false;
let qualityTab = 'pending';
let qualityLoadSequence = 0;
let palletLocationScanSequence = 0;
let currentMovementPallet = null;
let warehouseLocations = [];
let movementIdempotencyKey = null;
let currentCountContext = null;
let countScanSequence = 0;
let stockCountIdempotencyKey = null;
let pendingTransferPallets = [];
let transferDispatchIdempotencyKey = null;
let inTransitTransfers = [];
let currentReceivePallet = null;
let transferReceiveIdempotencyKey = null;
let operationsTab = 'count';
const fields = ['arrivalWeight', 'weightUnit', 'boxCount', 'bagWeight', 'bagsPerBox', 'bagsPerPallet', 'batchNumber', 'productName', 'location'];
const toast = document.createElement('div');
toast.className = 'erp-toast';
toast.setAttribute('role', 'status');
document.body.appendChild(toast);
let toastTimer;

function showToast(message) {
  toast.textContent = message;
  toast.classList.add('visible');
  window.clearTimeout(toastTimer);
  toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 3200);
}

function setApiStatus(message, connected = false) {
  const button = document.getElementById('apiConnectBtn');
  button.textContent = message;
  button.classList.toggle('connected', connected);
  button.classList.toggle('disconnected', !connected);
}

function openApiModal() {
  document.getElementById('apiBaseUrl').value = apiBaseUrl;
  document.getElementById('apiModal').classList.add('open');
}

function closeApiModal() {
  document.getElementById('apiModal').classList.remove('open');
}

async function apiRequest(path, options = {}, authorization = apiAuthorization) {
  const headers = new Headers(options.headers || {});
  headers.set('Accept', 'application/json');
  headers.set('X-Requested-With', 'XMLHttpRequest');
  const xsrf = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
  if (xsrf) headers.set('X-XSRF-TOKEN', decodeURIComponent(xsrf[1]));
  if (options.body) headers.set('Content-Type', 'application/json');
  const response = await fetch(`${apiBaseUrl}${path}`, { ...options, headers, credentials: 'same-origin' });
  const responseBody = await response.json().catch(() => null);
  if (!response.ok) {
    if (response.status === 401) {
      setApiStatus('登录失效 · 请回后台重新登录');
    }
    throw new Error(responseBody?.message || `后端请求失败（${response.status}）`);
  }
  return responseBody;
}

function toBasicAuthorization(username, password) {
  const bytes = new TextEncoder().encode(`${username}:${password}`);
  const binary = Array.from(bytes, (byte) => String.fromCharCode(byte)).join('');
  return `Basic ${btoa(binary)}`;
}

function populateReceivingLocations(locations) {
  const warehouseSelect = document.getElementById('warehouse');
  const locationSelect = document.getElementById('location');
  if (!warehouseSelect || !locationSelect || !locations.length) return;
  const warehouses = [...new Map(locations.map((l) => [l.warehouseCode, l.warehouseName])).entries()];
  warehouseSelect.replaceChildren(...warehouses.map(([code, name]) => {
    const option = document.createElement('option');
    option.value = code; option.textContent = name; return option;
  }));
  locationSelect.replaceChildren(...locations.map((l) => {
    const option = document.createElement('option');
    option.value = l.locationCode;
    option.dataset.warehouse = l.warehouseCode;
    option.textContent = `${l.locationCode} · ${l.locationName}`;
    return option;
  }));
}

function populateProducts(products) {
  const select = document.getElementById('productName');
  const oldCode = select.value;
  select.replaceChildren(...products.map((product) => {
    const option = document.createElement('option');
    option.value = product.productCode;
    option.textContent = product.name;
    option.dataset.code = product.productCode;
    option.dataset.class = product.classCode;
    option.dataset.weight = product.bagWeightKg;
    option.dataset.case = product.bagsPerBox;
    option.dataset.capacity = product.defaultBagsPerPallet;
    return option;
  }));
  document.getElementById('bagWeight').readOnly = true;
  if (products.some((product) => product.productCode === oldCode)) select.value = oldCode;
  else if (products.length) select.selectedIndex = 0;
  select.dispatchEvent(new Event('change', { bubbles: true }));
}

function addQualityFact(container, label, value) {
  const fact = document.createElement('div');
  const title = document.createElement('span');
  title.textContent = label;
  const detail = document.createElement('strong');
  detail.textContent = value;
  fact.append(title, detail);
  container.append(fact);
}

function renderPendingInspections(inspections) {
  const list = document.getElementById('qualityPendingList');
  document.getElementById('qualityPendingCount').textContent = String(inspections.length);
  document.getElementById('qualityTabCount').textContent = String(inspections.length);
  if (!inspections.length) {
    const empty = document.createElement('div');
    empty.className = 'quality-empty';
    empty.textContent = '当前没有待检托盘';
    list.replaceChildren(empty);
    return;
  }
  list.replaceChildren(...inspections.map((inspection) => {
    const card = document.createElement('article');
    card.className = 'panel quality-card';
    const header = document.createElement('div');
    header.className = 'quality-card-head';
    const description = document.createElement('div');
    const product = document.createElement('strong');
    product.textContent = `${inspection.productName} · ${inspection.productCode}`;
    const batch = document.createElement('small');
    batch.textContent = `批次 ${inspection.batchNumber}`;
    description.append(product, batch);
    const palletCode = document.createElement('span');
    palletCode.className = 'quality-pallet-code';
    palletCode.textContent = inspection.palletCode;
    header.append(description, palletCode);

    const facts = document.createElement('div');
    facts.className = 'quality-facts';
    addQualityFact(facts, '袋数 / 满托', `${inspection.bagCount} / ${inspection.capacity} 袋`);
    addQualityFact(facts, '库位', `${inspection.locationCode} · ${inspection.warehouseName}`);
    addQualityFact(facts, '生产日期', inspection.productionDate);
    addQualityFact(facts, '有效期至', inspection.expiryDate);
    addQualityFact(facts, '温区', inspection.temperatureZone);
    addQualityFact(facts, '收货时间', new Date(inspection.receivedAt).toLocaleString('zh-CN', { hour12: false }));

    const footer = document.createElement('div');
    footer.className = 'quality-card-foot';
    const noteLabel = document.createElement('label');
    noteLabel.textContent = '检验备注';
    const note = document.createElement('textarea');
    note.maxLength = 500;
    note.placeholder = '拒收时必须填写不合格原因';
    note.setAttribute('aria-label', `${inspection.palletCode} 检验备注`);
    noteLabel.append(note);
    const actions = document.createElement('div');
    actions.className = 'quality-actions';
    for (const [decision, label, extraClass] of [
      ['PASS', '检验合格 · 放行', ''],
      ['REJECT', '不合格 · 拒收', 'reject']
    ]) {
      const button = document.createElement('button');
      button.type = 'button';
      button.dataset.decision = decision;
      button.dataset.palletCode = inspection.palletCode;
      button.className = extraClass;
      button.textContent = label;
      actions.append(button);
    }
    footer.append(noteLabel, actions);
    card.append(header, facts, footer);
    return card;
  }));
}

function renderInspectionHistory(inspections) {
  const list = document.getElementById('qualityHistoryList');
  if (!inspections.length) {
    const empty = document.createElement('div');
    empty.className = 'quality-empty';
    empty.textContent = '还没有已完成的质量检验记录';
    list.replaceChildren(empty);
    return;
  }
  list.replaceChildren(...inspections.map((inspection) => {
    const card = document.createElement('article');
    card.className = 'panel quality-card';
    const header = document.createElement('div');
    header.className = 'quality-card-head';
    const details = document.createElement('div');
    const product = document.createElement('strong');
    product.textContent = `${inspection.productName} · ${inspection.productCode}`;
    const meta = document.createElement('small');
    meta.textContent = `${inspection.palletCode} · 批次 ${inspection.batchNumber}`;
    details.append(product, meta);
    const result = document.createElement('span');
    const passed = inspection.decision === 'PASS';
    result.className = `quality-result${passed ? '' : ' rejected'}`;
    result.textContent = passed ? '已放行' : '已拒收';
    header.append(details, result);
    const facts = document.createElement('div');
    facts.className = 'quality-facts';
    addQualityFact(facts, '检验员', inspection.inspectorName);
    addQualityFact(facts, '检验时间', new Date(inspection.inspectedAt).toLocaleString('zh-CN', { hour12: false }));
    addQualityFact(facts, '处理结果', inspection.qualityStatus);
    addQualityFact(facts, '检验备注', inspection.remarks || '—');
    card.append(header, facts);
    return card;
  }));
}

function setQualityTab(tab) {
  qualityTab = tab;
  document.querySelectorAll('[data-quality-tab]').forEach((button) => {
    button.classList.toggle('active', button.dataset.qualityTab === tab);
  });
  document.getElementById('qualityPendingList').hidden = tab !== 'pending';
  document.getElementById('qualityHistoryList').hidden = tab !== 'history';
}

async function loadQualityView() {
  const sequence = ++qualityLoadSequence;
  const notice = document.getElementById('qualityNotice');
  const pendingList = document.getElementById('qualityPendingList');
  if (!apiAuthorization) {
    notice.textContent = '请点击右上角“后端未连接”并连接 ERP 后端，加载待检托盘。';
    notice.hidden = false;
    pendingList.replaceChildren();
    document.getElementById('qualityHistoryList').replaceChildren();
    document.getElementById('qualityPendingCount').textContent = '—';
    document.getElementById('qualityTabCount').textContent = '0';
    return;
  }
  const refreshButton = document.getElementById('refreshQuality');
  refreshButton.disabled = true;
  notice.hidden = true;
  try {
    const [pending, history] = await Promise.all([
      apiRequest('/quality/inspections/pending'),
      apiRequest('/quality/inspections')
    ]);
    if (sequence !== qualityLoadSequence) return;
    renderPendingInspections(pending);
    renderInspectionHistory(history);
    setQualityTab(qualityTab);
  } catch (error) {
    if (sequence !== qualityLoadSequence) return;
    notice.textContent = `质量检验数据加载失败：${error.message}`;
    notice.hidden = false;
  } finally {
    if (sequence === qualityLoadSequence) refreshButton.disabled = false;
  }
}

document.getElementById('refreshQuality').addEventListener('click', loadQualityView);
document.querySelectorAll('[data-quality-tab]').forEach((button) => {
  button.addEventListener('click', () => setQualityTab(button.dataset.qualityTab));
});
document.getElementById('qualityPendingList').addEventListener('click', async (event) => {
  const button = event.target.closest('button[data-decision]');
  if (!button || !apiAuthorization) return;
  const inspectorName = document.getElementById('qualityInspector').value.trim();
  const remarks = button.closest('.quality-card').querySelector('textarea').value.trim();
  if (!inspectorName) {
    showToast('请填写检验员姓名');
    return;
  }
  if (button.dataset.decision === 'REJECT' && !remarks) {
    showToast('拒收时必须填写不合格原因');
    return;
  }
  if (button.dataset.decision === 'REJECT' &&
      !window.confirm(`确认拒收托盘 ${button.dataset.palletCode}？拒收后不能直接再次检验。`)) return;
  const cardButtons = button.closest('.quality-card').querySelectorAll('button');
  cardButtons.forEach((cardButton) => { cardButton.disabled = true; });
  try {
    const result = await apiRequest(
      `/quality/pallets/${encodeURIComponent(button.dataset.palletCode)}/inspection`,
      {
        method: 'POST',
        body: JSON.stringify({
          idempotencyKey: crypto.randomUUID(),
          inspectorName,
          decision: button.dataset.decision,
          remarks
        })
      }
    );
    showToast(result.decision === 'PASS' ? '检验通过，托盘已放行' : '检验不合格，托盘已拒收');
    await loadQualityView();
  } catch (error) {
    showToast(error.message || '提交质量检验失败');
    cardButtons.forEach((cardButton) => { cardButton.disabled = false; });
  }
});

function setMovementNotice(message, visible = true) {
  const notice = document.getElementById('movementNotice');
  notice.textContent = message;
  notice.hidden = !visible;
}

function renderMovementHistory(movements) {
  const list = document.getElementById('palletMovementHistory');
  if (!movements.length) {
    const empty = document.createElement('div');
    empty.className = 'quality-empty';
    empty.textContent = '该托盘暂无库位变更记录';
    list.replaceChildren(empty);
    return;
  }
  list.replaceChildren(...movements.map((movement) => {
    const item = document.createElement('article');
    item.className = 'movement-history-item';
    const route = document.createElement('strong');
    route.textContent = `${movement.fromLocationCode} → ${movement.toLocationCode}`;
    const details = document.createElement('small');
    details.textContent = `${movement.operatorName} · ${new Date(movement.movedAt).toLocaleString('zh-CN', { hour12: false })}`;
    item.append(route, details);
    return item;
  }));
}

function renderMovementPallet(label) {
  currentMovementPallet = label;
  document.getElementById('movementPalletDetails').hidden = false;
  document.getElementById('movementProductName').textContent = `${label.productName} · ${label.productCode}`;
  document.getElementById('movementPalletBatch').textContent = `批次 ${label.batchNumber}`;
  document.getElementById('movementPalletLabel').textContent = label.palletCode;
  document.getElementById('movementCurrentLocation').textContent = label.locationCode;
  document.getElementById('movementPalletQuantity').textContent = `${label.bagCount} / ${label.capacity} 袋`;
  document.getElementById('movementWarehouse').textContent = `${label.warehouseName} · ${label.temperatureZone}`;
  const qualityLabels = {
    PENDING_INSPECTION: '待检',
    RELEASED: '已放行',
    REJECTED: '已拒收'
  };
  const qualityStatus = document.getElementById('movementQualityStatus');
  qualityStatus.textContent = qualityLabels[label.qualityStatus] || label.qualityStatus;
  qualityStatus.classList.toggle('rejected', label.qualityStatus === 'REJECTED');
  const target = document.getElementById('movementTargetLocation');
  target.value = '';
  target.disabled = label.qualityStatus === 'REJECTED';
  document.getElementById('movementLocationOptions').replaceChildren(
    ...warehouseLocations
      .filter((location) => location.warehouseCode === label.warehouseCode &&
        location.locationCode !== label.locationCode)
      .map((location) => {
        const option = document.createElement('option');
        option.value = location.locationCode;
        option.label = `${location.locationName} · ${location.temperatureZone}`;
        return option;
      })
  );
  document.getElementById('confirmPalletMovement').disabled = true;
  if (label.qualityStatus === 'REJECTED') {
    setMovementNotice('该托盘已拒收，不能上架或移库。');
  } else if (!warehouseLocations.some((location) =>
    location.warehouseCode === label.warehouseCode && location.locationCode !== label.locationCode)) {
    setMovementNotice('当前仓库没有其他可选库位。');
  } else {
    setMovementNotice(`已读取托盘；当前库位 ${label.locationCode}。请扫描同一仓库的目标库位。`, true);
  }
}

async function loadMovementHistory(palletCode) {
  const movements = await apiRequest(
    `/inventory/pallets/${encodeURIComponent(palletCode)}/location-movements`
  );
  if (currentMovementPallet?.palletCode === palletCode) renderMovementHistory(movements);
}

async function loadPalletLocationView() {
  if (!apiAuthorization) {
    warehouseLocations = [];
    currentMovementPallet = null;
    movementIdempotencyKey = null;
    document.getElementById('movementPalletDetails').hidden = true;
    document.getElementById('movementTargetLocation').disabled = true;
    document.getElementById('confirmPalletMovement').disabled = true;
    document.getElementById('palletMovementHistory').replaceChildren();
    setMovementNotice('请先连接 ERP 后端，再使用 PDA 扫码上架 / 移库。');
    return;
  }
  try {
    const locations = await apiRequest('/inventory/locations');
    if (!Array.isArray(locations)) throw new Error('后端未返回库位列表');
    warehouseLocations = locations;
    setMovementNotice('扫描托盘标签开始操作。');
  } catch (error) {
    setMovementNotice(`库位列表加载失败：${error.message}`);
  }
}

async function scanMovementPallet() {
  const palletCode = document.getElementById('movementPalletCode').value.trim();
  if (!palletCode) {
    showToast('请扫描托盘标签码');
    return;
  }
  if (!apiAuthorization) {
    setMovementNotice('请先连接 ERP 后端，再读取托盘。');
    return;
  }
  const sequence = ++palletLocationScanSequence;
  const button = document.getElementById('loadMovementPallet');
  button.disabled = true;
  setMovementNotice('正在读取托盘和库位信息…');
  try {
    if (!warehouseLocations.length) {
      const locations = await apiRequest('/inventory/locations');
      if (!Array.isArray(locations)) throw new Error('后端未返回库位列表');
      warehouseLocations = locations;
    }
    const label = await apiRequest(`/inventory/pallets/${encodeURIComponent(palletCode)}/label`);
    if (sequence !== palletLocationScanSequence) return;
    renderMovementPallet(label);
    movementIdempotencyKey = null;
    try {
      await loadMovementHistory(label.palletCode);
    } catch (error) {
      setMovementNotice(`托盘已读取；库位历史加载失败：${error.message}`);
    }
  } catch (error) {
    if (sequence === palletLocationScanSequence) {
      currentMovementPallet = null;
      document.getElementById('movementPalletDetails').hidden = true;
      renderMovementHistory([]);
      setMovementNotice(`托盘读取失败：${error.message}`);
    }
  } finally {
    if (sequence === palletLocationScanSequence) button.disabled = false;
  }
}

function updateMovementSubmitState() {
  const targetCode = document.getElementById('movementTargetLocation').value.trim();
  const operatorName = document.getElementById('movementOperator').value.trim();
  const destination = warehouseLocations.find((location) =>
    location.locationCode === targetCode &&
    location.warehouseCode === currentMovementPallet?.warehouseCode);
  document.getElementById('confirmPalletMovement').disabled =
    !apiAuthorization || !currentMovementPallet || currentMovementPallet.qualityStatus === 'REJECTED' ||
    !destination || destination.locationCode === currentMovementPallet.locationCode ||
    !operatorName;
}

async function confirmPalletMovement() {
  if (!apiAuthorization || !currentMovementPallet) return;
  const button = document.getElementById('confirmPalletMovement');
  const targetCode = document.getElementById('movementTargetLocation').value.trim();
  const operatorName = document.getElementById('movementOperator').value.trim();
  const destination = warehouseLocations.find((location) =>
    location.locationCode === targetCode &&
    location.warehouseCode === currentMovementPallet.warehouseCode);
  if (!destination || destination.locationCode === currentMovementPallet.locationCode) {
    showToast('请扫描当前仓库内不同的目标库位');
    return;
  }
  if (!operatorName) {
    showToast('请填写操作员姓名');
    return;
  }
  movementIdempotencyKey ||= crypto.randomUUID();
  button.disabled = true;
  try {
    const movement = await apiRequest(
      `/inventory/pallets/${encodeURIComponent(currentMovementPallet.palletCode)}/location-movements`,
      {
        method: 'POST',
        body: JSON.stringify({
          idempotencyKey: movementIdempotencyKey,
          operatorName,
          fromLocationCode: currentMovementPallet.locationCode,
          toLocationCode: destination.locationCode
        })
      }
    );
    movementIdempotencyKey = null;
    currentMovementPallet.locationCode = movement.toLocationCode;
    document.getElementById('movementCurrentLocation').textContent = movement.toLocationCode;
    document.getElementById('movementTargetLocation').value = '';
    renderMovementPallet(currentMovementPallet);
    await loadMovementHistory(movement.palletCode);
    showToast(`托盘 ${movement.palletCode} 已移至 ${movement.toLocationCode}`);
  } catch (error) {
    setMovementNotice(`上架 / 移库失败：${error.message}`);
  } finally {
    updateMovementSubmitState();
  }
}

document.getElementById('loadMovementPallet').addEventListener('click', scanMovementPallet);
document.getElementById('movementPalletCode').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    scanMovementPallet();
  }
});
document.getElementById('movementPalletCode').addEventListener('input', (event) => {
  if (currentMovementPallet?.palletCode !== event.target.value.trim()) {
    palletLocationScanSequence++;
    currentMovementPallet = null;
    movementIdempotencyKey = null;
    document.getElementById('movementPalletDetails').hidden = true;
    renderMovementHistory([]);
  }
});
document.getElementById('movementTargetLocation').addEventListener('input', () => {
  movementIdempotencyKey = null;
  updateMovementSubmitState();
});
document.getElementById('movementTargetLocation').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    confirmPalletMovement();
  }
});
document.getElementById('movementOperator').addEventListener('input', () => {
  movementIdempotencyKey = null;
  updateMovementSubmitState();
});
document.getElementById('confirmPalletMovement').addEventListener('click', confirmPalletMovement);

function setOperationsNotice(id, message, visible = true) {
  const notice = document.getElementById(id);
  notice.textContent = message;
  notice.hidden = !visible;
}

function setOperationsTab(tab) {
  operationsTab = tab;
  document.querySelectorAll('[data-operations-tab]').forEach((button) => {
    button.classList.toggle('active', button.dataset.operationsTab === tab);
  });
  document.getElementById('stockCountPane').hidden = tab !== 'count';
  document.getElementById('warehouseTransferPane').hidden = tab !== 'transfer';
}

function renderStockCountHistory(records) {
  const list = document.getElementById('stockCountHistory');
  if (!records.length) {
    const empty = document.createElement('div');
    empty.className = 'quality-empty';
    empty.textContent = '完成本次盘点后，记录将在此显示';
    list.replaceChildren(empty);
    return;
  }
  list.replaceChildren(...records.map((record) => {
    const item = document.createElement('article');
    item.className = 'movement-history-item';
    const summary = document.createElement('strong');
    const delta = Number(record.quantityDelta);
    summary.textContent = `${record.systemBagCount} → ${record.countedBagCount} 袋 · 差异 ${delta > 0 ? '+' : ''}${delta}`;
    const details = document.createElement('small');
    details.textContent = `${record.operatorName} · ${record.remarks || '无差异备注'} · ${new Date(record.countedAt).toLocaleString('zh-CN', { hour12: false })}`;
    item.append(summary, details);
    return item;
  }));
}

function renderStockCountResult(record) {
  const result = document.getElementById('countResult');
  const delta = Number(record.quantityDelta);
  result.textContent = `盘点已过账：账面 ${record.systemBagCount} 袋，实盘 ${record.countedBagCount} 袋，差异 ${delta > 0 ? '+' : ''}${delta} 袋。当前库存状态：${record.palletStatus}。`;
  result.classList.toggle('has-variance', delta !== 0);
  result.hidden = false;
}

async function loadStockCountHistory(palletCode) {
  const records = await apiRequest(
    `/inventory/pallets/${encodeURIComponent(palletCode)}/stock-counts`
  );
  if (currentCountContext?.palletCode === palletCode) renderStockCountHistory(records);
}

async function scanPalletForCount() {
  const palletCode = document.getElementById('countPalletCode').value.trim();
  if (!palletCode) {
    showToast('请扫描托盘标签码');
    return;
  }
  if (!apiAuthorization) {
    setOperationsNotice('countNotice', '请先连接 ERP 后端，再读取待盘点托盘。');
    return;
  }
  const sequence = ++countScanSequence;
  const button = document.getElementById('loadCountPallet');
  button.disabled = true;
  setOperationsNotice('countNotice', '正在读取盲盘信息…');
  try {
    const context = await apiRequest(
      `/inventory/pallets/${encodeURIComponent(palletCode)}/count-context`
    );
    if (sequence !== countScanSequence) return;
    currentCountContext = context;
    document.getElementById('countPalletDetails').hidden = false;
    document.getElementById('countProductName').textContent = `${context.productName} · ${context.productCode}`;
    document.getElementById('countBatchNumber').textContent = `批次 ${context.batchNumber}`;
    document.getElementById('countPalletLabel').textContent = context.palletCode;
    document.getElementById('countCurrentLocation').textContent = context.locationCode;
    document.getElementById('countPalletCapacity').textContent = `${context.capacity} 袋`;
    document.getElementById('countWarehouse').textContent = context.warehouseName;
    document.getElementById('countQualityStatus').textContent = {
      PENDING_INSPECTION: '待检',
      RELEASED: '已放行',
      REJECTED: '已拒收'
    }[context.qualityStatus] || context.qualityStatus;
    const countInput = document.getElementById('countPhysicalBags');
    countInput.value = '';
    countInput.max = String(context.capacity);
    document.getElementById('countRemarks').value = '';
    document.getElementById('countResult').hidden = true;
    stockCountIdempotencyKey = null;
    renderStockCountHistory([]);
    setOperationsNotice('countNotice', '已读取托盘。账面袋数保持隐藏，请先清点实物后录入。');
    updateStockCountSubmitState();
  } catch (error) {
    if (sequence === countScanSequence) {
      currentCountContext = null;
      document.getElementById('countPalletDetails').hidden = true;
      renderStockCountHistory([]);
      setOperationsNotice('countNotice', `托盘读取失败：${error.message}`);
    }
  } finally {
    if (sequence === countScanSequence) button.disabled = false;
  }
}

function updateStockCountSubmitState() {
  const inputValue = document.getElementById('countPhysicalBags').value;
  const count = Number(inputValue);
  const operator = document.getElementById('countOperator').value.trim();
  document.getElementById('submitStockCount').disabled =
    !apiAuthorization || !currentCountContext || inputValue === '' ||
    !Number.isInteger(count) || count < 0 || count > currentCountContext.capacity || !operator;
}

async function submitStockCount() {
  if (!apiAuthorization || !currentCountContext) return;
  const count = Number(document.getElementById('countPhysicalBags').value);
  const operatorName = document.getElementById('countOperator').value.trim();
  const remarks = document.getElementById('countRemarks').value.trim();
  if (!Number.isInteger(count) || count < 0 || count > currentCountContext.capacity) {
    showToast(`实盘袋数须为 0 至 ${currentCountContext.capacity} 的整数`);
    return;
  }
  if (!operatorName) {
    showToast('请填写盘点员姓名');
    return;
  }
  stockCountIdempotencyKey ||= crypto.randomUUID();
  const button = document.getElementById('submitStockCount');
  button.disabled = true;
  try {
    const record = await apiRequest(
      `/inventory/pallets/${encodeURIComponent(currentCountContext.palletCode)}/stock-counts`,
      {
        method: 'POST',
        body: JSON.stringify({
          idempotencyKey: stockCountIdempotencyKey,
          operatorName,
          countedBagCount: count,
          remarks: remarks || null
        })
      }
    );
    stockCountIdempotencyKey = null;
    renderStockCountResult(record);
    await loadStockCountHistory(record.palletCode);
    setOperationsNotice('countNotice', '盘点数量已过账并写入审计记录。');
  } catch (error) {
    setOperationsNotice('countNotice', `盘点提交失败：${error.message}`);
  } finally {
    updateStockCountSubmitState();
  }
}

document.querySelectorAll('[data-operations-tab]').forEach((button) => {
  button.addEventListener('click', () => setOperationsTab(button.dataset.operationsTab));
});
document.getElementById('loadCountPallet').addEventListener('click', scanPalletForCount);
document.getElementById('countPalletCode').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    scanPalletForCount();
  }
});
document.getElementById('countPalletCode').addEventListener('input', (event) => {
  if (currentCountContext?.palletCode !== event.target.value.trim()) {
    countScanSequence++;
    currentCountContext = null;
    stockCountIdempotencyKey = null;
    document.getElementById('loadCountPallet').disabled = false;
    document.getElementById('countPalletDetails').hidden = true;
    renderStockCountHistory([]);
    updateStockCountSubmitState();
  }
});
for (const id of ['countPhysicalBags', 'countOperator', 'countRemarks']) {
  document.getElementById(id).addEventListener('input', () => {
    stockCountIdempotencyKey = null;
    updateStockCountSubmitState();
  });
}
document.getElementById('countPhysicalBags').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    submitStockCount();
  }
});
document.getElementById('submitStockCount').addEventListener('click', submitStockCount);

function populateWarehouseSelects() {
  const warehouses = Array.from(new Map(warehouseLocations.map((location) => [
    location.warehouseCode,
    { code: location.warehouseCode, name: location.warehouseName }
  ])).values());
  const fillSelect = (id, preferred) => {
    const select = document.getElementById(id);
    const previous = select.value;
    select.replaceChildren(...warehouses.map((warehouse) => {
      const option = document.createElement('option');
      option.value = warehouse.code;
      option.textContent = `${warehouse.name} · ${warehouse.code}`;
      return option;
    }));
    select.value = warehouses.some((warehouse) => warehouse.code === previous)
      ? previous
      : (warehouses.some((warehouse) => warehouse.code === preferred) ? preferred : warehouses[0]?.code || '');
  };
  fillSelect('transferSourceWarehouse', 'FG-COLD');
  fillSelect('transferDestinationWarehouse', 'FL-ROOM');
  if (document.getElementById('transferSourceWarehouse').value ===
      document.getElementById('transferDestinationWarehouse').value) {
    const alternative = warehouses.find((warehouse) =>
      warehouse.code !== document.getElementById('transferSourceWarehouse').value);
    if (alternative) document.getElementById('transferDestinationWarehouse').value = alternative.code;
  }
  fillSelect('receiveDestinationWarehouse', 'FL-ROOM');
}

function refreshReceiveLocationOptions() {
  const warehouseCode = document.getElementById('receiveDestinationWarehouse').value;
  document.getElementById('receiveLocationOptions').replaceChildren(
    ...warehouseLocations.filter((location) => location.warehouseCode === warehouseCode).map((location) => {
      const option = document.createElement('option');
      option.value = location.locationCode;
      option.label = `${location.locationName} · ${location.temperatureZone}`;
      return option;
    })
  );
}

async function loadInventoryOperationsView() {
  if (!apiAuthorization) {
    warehouseLocations = [];
    inTransitTransfers = [];
    currentCountContext = null;
    document.getElementById('countPalletDetails').hidden = true;
    document.getElementById('submitStockCount').disabled = true;
    document.getElementById('incomingTransferSelect').replaceChildren(
      new Option('请先连接 ERP 后端', '')
    );
    setOperationsNotice('countNotice', '请先连接 ERP 后端，再进行库存盘点。');
    setOperationsNotice('transferDispatchNotice', '请先连接 ERP 后端，再创建跨仓调拨。');
    setOperationsNotice('incomingTransferNotice', '请先连接 ERP 后端，再查询在途调拨。');
    return;
  }
  try {
    const locations = await apiRequest('/inventory/locations');
    if (!Array.isArray(locations) || !locations.length) throw new Error('后端未返回仓库库位');
    warehouseLocations = locations;
    populateWarehouseSelects();
    refreshReceiveLocationOptions();
    setOperationsNotice('countNotice', '扫描托盘码开始盲盘。');
    setOperationsNotice('transferDispatchNotice', '扫描源仓托盘加入调拨单。');
    await loadIncomingTransfers();
  } catch (error) {
    setOperationsNotice('countNotice', `仓库数据加载失败：${error.message}`);
    setOperationsNotice('transferDispatchNotice', `仓库数据加载失败：${error.message}`);
    setOperationsNotice('incomingTransferNotice', `在途调拨加载失败：${error.message}`);
  }
}

function renderTransferPalletList() {
  const list = document.getElementById('transferPalletList');
  if (!pendingTransferPallets.length) {
    const empty = document.createElement('div');
    empty.className = 'quality-empty';
    empty.textContent = '尚未添加调拨托盘';
    list.replaceChildren(empty);
    updateDispatchButton();
    return;
  }
  list.replaceChildren(...pendingTransferPallets.map((pallet) => {
    const item = document.createElement('div');
    item.className = 'transfer-pallet-item';
    const description = document.createElement('div');
    const product = document.createElement('strong');
    product.textContent = `${pallet.productName} · ${pallet.palletCode}`;
    const details = document.createElement('small');
    details.textContent = `批次 ${pallet.batchNumber} · ${pallet.locationCode} · ${pallet.bagCount} 袋`;
    description.append(product, details);
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.dataset.removePallet = pallet.palletCode;
    remove.textContent = '移除';
    item.append(description, remove);
    return item;
  }));
  updateDispatchButton();
}

function updateDispatchButton() {
  const source = document.getElementById('transferSourceWarehouse').value;
  const destination = document.getElementById('transferDestinationWarehouse').value;
  const dispatcher = document.getElementById('transferDispatcher').value.trim();
  document.getElementById('dispatchTransfer').disabled =
    !apiAuthorization || !pendingTransferPallets.length || !dispatcher || !source ||
    !destination || source === destination;
}

async function addPalletToTransfer() {
  const codeInput = document.getElementById('transferPalletCode');
  const palletCode = codeInput.value.trim();
  if (!palletCode) {
    showToast('请扫描托盘标签码');
    return;
  }
  const sourceWarehouseCode = document.getElementById('transferSourceWarehouse').value;
  const button = document.getElementById('addTransferPallet');
  button.disabled = true;
  try {
    const pallet = await apiRequest(`/inventory/pallets/${encodeURIComponent(palletCode)}/label`);
    if (pallet.status !== 'IN_STOCK') throw new Error('仅在库托盘可以加入调拨');
    if (pallet.qualityStatus === 'REJECTED') throw new Error('拒收托盘不能调拨');
    if (pallet.warehouseCode !== sourceWarehouseCode) throw new Error('托盘不属于当前源仓库');
    if (pendingTransferPallets.some((item) => item.palletCode === palletCode)) {
      throw new Error('该托盘已在调拨清单中');
    }
    pendingTransferPallets.push(pallet);
    transferDispatchIdempotencyKey = null;
    codeInput.value = '';
    setOperationsNotice('transferDispatchNotice', `已加入托盘 ${palletCode}。`, true);
    renderTransferPalletList();
  } catch (error) {
    setOperationsNotice('transferDispatchNotice', `托盘未加入：${error.message}`);
  } finally {
    button.disabled = false;
  }
}

async function dispatchWarehouseTransfer() {
  const sourceWarehouseCode = document.getElementById('transferSourceWarehouse').value;
  const destinationWarehouseCode = document.getElementById('transferDestinationWarehouse').value;
  const operatorName = document.getElementById('transferDispatcher').value.trim();
  if (!pendingTransferPallets.length || !operatorName || sourceWarehouseCode === destinationWarehouseCode) {
    showToast('请确认调拨托盘、操作员和不同的源/目标仓库');
    return;
  }
  transferDispatchIdempotencyKey ||= crypto.randomUUID();
  const button = document.getElementById('dispatchTransfer');
  button.disabled = true;
  try {
    const transfer = await apiRequest('/inventory/transfers', {
      method: 'POST',
      body: JSON.stringify({
        idempotencyKey: transferDispatchIdempotencyKey,
        sourceWarehouseCode,
        destinationWarehouseCode,
        operatorName,
        palletCodes: pendingTransferPallets.map((pallet) => pallet.palletCode)
      })
    });
    transferDispatchIdempotencyKey = null;
    pendingTransferPallets = [];
    document.getElementById('transferDispatchResult').textContent =
      `${transfer.transferNumber} · ${transfer.pallets.length} 托已发出，在途等待目标仓收货。`;
    setOperationsNotice('transferDispatchNotice', '调拨已发出，库存状态转为在途。');
    renderTransferPalletList();
    if (document.getElementById('receiveDestinationWarehouse').value === destinationWarehouseCode) {
      await loadIncomingTransfers(transfer.transferNumber);
    }
  } catch (error) {
    setOperationsNotice('transferDispatchNotice', `调拨发出失败：${error.message}`);
  } finally {
    updateDispatchButton();
  }
}

function renderIncomingTransferPallets() {
  const transferNumber = document.getElementById('incomingTransferSelect').value;
  const transfer = inTransitTransfers.find((item) => item.transferNumber === transferNumber);
  const list = document.getElementById('incomingTransferPallets');
  const palletInput = document.getElementById('receivePalletCode');
  const locationInput = document.getElementById('receiveLocationCode');
  currentReceivePallet = null;
  transferReceiveIdempotencyKey = null;
  palletInput.value = '';
  locationInput.value = '';
  palletInput.disabled = !transfer;
  locationInput.disabled = true;
  document.getElementById('confirmTransferReceipt').disabled = true;
  if (!transfer) {
    const empty = document.createElement('div');
    empty.className = 'quality-empty';
    empty.textContent = '当前目标仓没有在途调拨';
    list.replaceChildren(empty);
    return;
  }
  list.replaceChildren(...transfer.pallets.map((pallet) => {
    const item = document.createElement('div');
    item.className = `transfer-pallet-item${pallet.status === 'RECEIVED' ? ' received' : ''}`;
    const description = document.createElement('div');
    const code = document.createElement('strong');
    code.textContent = `${pallet.palletCode} · ${pallet.productName}`;
    const details = document.createElement('small');
    details.textContent = `${pallet.batchNumber} · ${pallet.bagCountAtDispatch} 袋 · ${pallet.sourceLocationCode}${pallet.destinationLocationCode ? ` → ${pallet.destinationLocationCode}` : ''}`;
    description.append(code, details);
    const status = document.createElement('span');
    status.textContent = pallet.status === 'RECEIVED' ? '已收货' : '在途';
    item.append(description, status);
    return item;
  }));
  refreshReceiveLocationOptions();
}

async function loadIncomingTransfers(preferredTransferNumber = '') {
  if (!apiAuthorization) return;
  const warehouseCode = document.getElementById('receiveDestinationWarehouse').value;
  if (!warehouseCode) return;
  try {
    const transfers = await apiRequest(
      `/inventory/transfers/in-transit?destinationWarehouseCode=${encodeURIComponent(warehouseCode)}`
    );
    if (!Array.isArray(transfers)) throw new Error('后端未返回在途调拨单');
    inTransitTransfers = transfers;
    const select = document.getElementById('incomingTransferSelect');
    const previous = preferredTransferNumber || select.value;
    select.replaceChildren(new Option('选择调拨单', ''));
    select.append(...transfers.map((transfer) => {
      const option = document.createElement('option');
      option.value = transfer.transferNumber;
      const pendingCount = transfer.pallets.filter((pallet) => pallet.status === 'IN_TRANSIT').length;
      option.textContent = `${transfer.transferNumber} · ${transfer.sourceWarehouseName} · ${pendingCount} 托待收`;
      return option;
    }));
    select.value = transfers.some((transfer) => transfer.transferNumber === previous)
      ? previous
      : (transfers[0]?.transferNumber || '');
    renderIncomingTransferPallets();
    setOperationsNotice('incomingTransferNotice',
      transfers.length ? `目标仓有 ${transfers.length} 张在途调拨单。` : '当前目标仓没有在途调拨。');
  } catch (error) {
    inTransitTransfers = [];
    renderIncomingTransferPallets();
    setOperationsNotice('incomingTransferNotice', `在途调拨加载失败：${error.message}`);
  }
}

function updateTransferReceiveButton() {
  const transfer = inTransitTransfers.find((item) =>
    item.transferNumber === document.getElementById('incomingTransferSelect').value);
  const locationCode = document.getElementById('receiveLocationCode').value.trim();
  const operatorName = document.getElementById('transferReceiver').value.trim();
  const location = warehouseLocations.find((item) =>
    item.locationCode === locationCode &&
    item.warehouseCode === transfer?.destinationWarehouseCode);
  document.getElementById('confirmTransferReceipt').disabled =
    !apiAuthorization || !transfer || !currentReceivePallet ||
    currentReceivePallet.status !== 'IN_TRANSIT' || !location || !operatorName;
}

function scanTransferReceiptPallet() {
  const transfer = inTransitTransfers.find((item) =>
    item.transferNumber === document.getElementById('incomingTransferSelect').value);
  const palletCode = document.getElementById('receivePalletCode').value.trim();
  if (!transfer || !palletCode) {
    showToast('请选择在途调拨单并扫描托盘码');
    return;
  }
  const pallet = transfer.pallets.find((item) =>
    item.palletCode === palletCode && item.status === 'IN_TRANSIT');
  if (!pallet) {
    currentReceivePallet = null;
    document.getElementById('receiveLocationCode').disabled = true;
    setOperationsNotice('incomingTransferNotice', '该托盘不在所选调拨单的待收清单中。');
    updateTransferReceiveButton();
    return;
  }
  currentReceivePallet = pallet;
  transferReceiveIdempotencyKey = null;
  document.getElementById('receiveLocationCode').disabled = false;
  document.getElementById('receiveLocationCode').value = '';
  refreshReceiveLocationOptions();
  setOperationsNotice('incomingTransferNotice',
    `已扫描 ${palletCode}。请扫描 ${transfer.destinationWarehouseName} 内的目标库位。`);
  updateTransferReceiveButton();
}

async function confirmTransferPalletReceipt() {
  const transferNumber = document.getElementById('incomingTransferSelect').value;
  const receiverName = document.getElementById('transferReceiver').value.trim();
  const destinationLocationCode = document.getElementById('receiveLocationCode').value.trim();
  if (!transferNumber || !currentReceivePallet || !receiverName || !destinationLocationCode) {
    showToast('请扫描待收托盘、目标库位并填写收货员');
    return;
  }
  transferReceiveIdempotencyKey ||= crypto.randomUUID();
  const button = document.getElementById('confirmTransferReceipt');
  button.disabled = true;
  try {
    const transfer = await apiRequest(
      `/inventory/transfers/${encodeURIComponent(transferNumber)}/pallets/${encodeURIComponent(currentReceivePallet.palletCode)}/receive`,
      {
        method: 'POST',
        body: JSON.stringify({
          idempotencyKey: transferReceiveIdempotencyKey,
          receiverName,
          destinationLocationCode
        })
      }
    );
    transferReceiveIdempotencyKey = null;
    currentReceivePallet = null;
    await loadIncomingTransfers(transfer.status === 'IN_TRANSIT' ? transfer.transferNumber : '');
    showToast(transfer.status === 'COMPLETED'
      ? `调拨 ${transfer.transferNumber} 已全部收货`
      : `托盘已收货，调拨 ${transfer.transferNumber} 仍有在途托盘`);
  } catch (error) {
    setOperationsNotice('incomingTransferNotice', `托盘收货失败：${error.message}`);
  } finally {
    updateTransferReceiveButton();
  }
}

document.getElementById('addTransferPallet').addEventListener('click', addPalletToTransfer);
document.getElementById('transferPalletCode').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    addPalletToTransfer();
  }
});
document.getElementById('transferPalletList').addEventListener('click', (event) => {
  const button = event.target.closest('button[data-remove-pallet]');
  if (!button) return;
  pendingTransferPallets = pendingTransferPallets.filter((pallet) =>
    pallet.palletCode !== button.dataset.removePallet);
  transferDispatchIdempotencyKey = null;
  renderTransferPalletList();
});
document.getElementById('transferSourceWarehouse').addEventListener('change', () => {
  if (pendingTransferPallets.length) {
    pendingTransferPallets = [];
    setOperationsNotice('transferDispatchNotice', '源仓库已更改，已清空此前扫描的托盘清单。');
    renderTransferPalletList();
  }
  transferDispatchIdempotencyKey = null;
  updateDispatchButton();
});
for (const id of ['transferDestinationWarehouse', 'transferDispatcher']) {
  document.getElementById(id).addEventListener('change', () => {
    transferDispatchIdempotencyKey = null;
    updateDispatchButton();
  });
  document.getElementById(id).addEventListener('input', () => {
    transferDispatchIdempotencyKey = null;
    updateDispatchButton();
  });
}
document.getElementById('dispatchTransfer').addEventListener('click', dispatchWarehouseTransfer);
document.getElementById('receiveDestinationWarehouse').addEventListener('change', () => {
  refreshReceiveLocationOptions();
  loadIncomingTransfers();
});
document.getElementById('incomingTransferSelect').addEventListener('change', renderIncomingTransferPallets);
document.getElementById('receivePalletCode').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    scanTransferReceiptPallet();
  }
});
document.getElementById('receivePalletCode').addEventListener('input', (event) => {
  if (currentReceivePallet?.palletCode !== event.target.value.trim()) {
    currentReceivePallet = null;
    transferReceiveIdempotencyKey = null;
    document.getElementById('receiveLocationCode').value = '';
    document.getElementById('receiveLocationCode').disabled = true;
    updateTransferReceiveButton();
  }
});
document.getElementById('receiveLocationCode').addEventListener('input', () => {
  transferReceiveIdempotencyKey = null;
  updateTransferReceiveButton();
});
document.getElementById('receiveLocationCode').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') {
    event.preventDefault();
    confirmTransferPalletReceipt();
  }
});
document.getElementById('transferReceiver').addEventListener('input', () => {
  transferReceiveIdempotencyKey = null;
  updateTransferReceiveButton();
});
document.getElementById('confirmTransferReceipt').addEventListener('click', confirmTransferPalletReceipt);

document.getElementById('apiConnectBtn').addEventListener('click', openApiModal);
document.getElementById('closeApiModal').addEventListener('click', closeApiModal);
document.getElementById('cancelApiConnect').addEventListener('click', closeApiModal);
document.getElementById('apiModal').addEventListener('click', (event) => {
  if (event.target === event.currentTarget) closeApiModal();
});
document.getElementById('apiForm').addEventListener('submit', async (event) => {
  event.preventDefault();
  // 已接入 AureusERP：用后台登录态重连，不再填 API 地址/账号密码
  try {
    const [products, locations] = await Promise.all([
      apiRequest('/inventory/products'),
      apiRequest('/inventory/locations')
    ]);
    if (Array.isArray(locations)) { warehouseLocations = locations; populateReceivingLocations(locations); }
    if (Array.isArray(products) && products.length) populateProducts(products);
    setApiStatus('AureusERP 已连接', true);
    closeApiModal();
    showToast(`已连接 AureusERP · ${products.length} 个产品 · ${locations.length} 个库位`);
    refreshFromInputs();
  } catch (error) {
    setApiStatus('连接失败 · 请先登录后台');
    showToast(error.message || '连接失败');
  }
});

function getCalculation() {
  const weight = Number(document.getElementById('arrivalWeight').value);
  const unit = document.getElementById('weightUnit').value;
  const bagWeight = Number(document.getElementById('bagWeight').value);
  const bagsPerPallet = Number(document.getElementById('bagsPerPallet').value);
  const totalKg = weight * (unit === 'ton' ? 1000 : 1);
  const rawBags = totalKg / bagWeight;
  const bags = Math.round(rawBags);
  const valid = Number.isFinite(totalKg) && totalKg > 0 && bagWeight > 0 &&
    bagsPerPallet > 0 && Number.isInteger(bagsPerPallet) &&
    Math.abs(rawBags - bags) < 1e-8;
  return { totalKg, bagWeight, bagsPerPallet, bags, valid };
}

function drawBarcode(code) {
  const patterns = [
    '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213','221312','231212',
    '112232','122132','122231','113222','123122','123221','223211','221132','221231','213212','223112','312131',
    '311222','321122','321221','312212','322112','322211','212123','212321','232121','111323','131123','131321',
    '112313','132113','132311','211313','231113','231311','112133','112331','132131','113123','113321','133121',
    '313121','211331','231131','213113','213311','213131','311123','311321','331121','312113','312311','332111',
    '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214','112412','122114',
    '122411','142112','142211','241211','221114','413111','241112','134111','111242','121142','121241','114212',
    '124112','124211','411212','421112','421211','212141','214121','412121','111143','111341','131141','114113',
    '114311','411113','411311','113141','114131','311141','411131','211412','211214','211232','2331112'
  ];
  const values = [104, ...Array.from(code, (character) => character.charCodeAt(0) - 32)];
  const checksum = values.reduce((total, value, index) => total + value * (index || 1), 0) % 103;
  values.push(checksum, 106);
  const moduleWidth = 2;
  const quietZone = 20;
  const totalModules = values.reduce((total, value) => total + patterns[value].split('').reduce((sum, width) => sum + Number(width), 0), 0);
  const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
  svg.setAttribute('viewBox', `0 0 ${totalModules * moduleWidth + quietZone * 2} 54`);
  svg.setAttribute('preserveAspectRatio', 'none');
  let x = quietZone;
  for (const value of values) {
    let drawBar = true;
    for (const width of patterns[value]) {
      const barWidth = Number(width) * moduleWidth;
      if (drawBar) {
        const bar = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        bar.setAttribute('x', String(x));
        bar.setAttribute('y', '0');
        bar.setAttribute('width', String(barWidth));
        bar.setAttribute('height', '54');
        bar.setAttribute('fill', '#15191f');
        svg.appendChild(bar);
      }
      x += barWidth;
      drawBar = !drawBar;
    }
  }
  const barcode = document.getElementById('labelBarcode');
  barcode.replaceChildren(svg);
}

function drawQr(code) {
  const size = 21;
  const cells = Array.from({ length: size }, () => Array(size).fill(false));
  const reserved = Array.from({ length: size }, () => Array(size).fill(false));
  const addFinder = (left, top) => {
    for (let y = -1; y <= 7; y += 1) {
      for (let x = -1; x <= 7; x += 1) {
        const px = left + x;
        const py = top + y;
        if (px < 0 || py < 0 || px >= size || py >= size) continue;
        reserved[py][px] = true;
        cells[py][px] = x >= 0 && x <= 6 && y >= 0 && y <= 6 &&
          (x === 0 || x === 6 || y === 0 || y === 6 || (x >= 2 && x <= 4 && y >= 2 && y <= 4));
      }
    }
  };
  addFinder(0, 0);
  addFinder(size - 7, 0);
  addFinder(0, size - 7);
  let seed = Array.from(code).reduce((total, character) => total + character.charCodeAt(0), 0);
  for (let y = size - 1; y >= 0; y -= 1) {
    for (let x = size - 1; x >= 0; x -= 1) {
      if (reserved[y][x]) continue;
      seed = (seed * 1664525 + 1013904223) >>> 0;
      cells[y][x] = (seed & 1) === 1;
    }
  }
  const qr = document.getElementById('labelQr');
  qr.replaceChildren(...cells.flatMap((row) => row.map((dark) => {
    const cell = document.createElement('i');
    if (dark) cell.className = 'dark';
    return cell;
  })));
}

function renderConfirmedLabel(label, receiptNumber, totalPallets) {
  const palletCode = label.palletCode;
  const bagCount = new Intl.NumberFormat('zh-CN').format(label.bagCount);
  const netWeight = new Intl.NumberFormat('zh-CN', { maximumFractionDigits: 3 }).format(label.totalNetWeightKg);
  const createdAt = new Date(label.createdAt).toLocaleString('zh-CN', { hour12: false });
  const isPartial = label.bagCount < label.capacity;
  const qualityLabels = {
    PENDING_INSPECTION: '待检 · 不得投料',
    RELEASED: '已放行',
    REJECTED: '已拒收'
  };
  const qualityLabel = qualityLabels[label.qualityStatus] || label.qualityStatus;
  document.getElementById('labelClass').textContent = `${label.productClass === 'FL' ? '辅料' : '成品'} ${label.productClass}`;
  document.getElementById('labelPalletCode').textContent = palletCode;
  document.getElementById('labelBarcodeText').textContent = palletCode;
  document.getElementById('labelCreatedAt').textContent = `建托 ${createdAt}`;
  document.getElementById('labelTotalPallets').textContent = `${totalPallets} 托`;
  document.getElementById('labelPartialSummary').textContent = isPartial ? `1 托（${bagCount} 袋）` : '0 托';
  document.getElementById('labelProductName').textContent = label.productName;
  document.getElementById('labelProductCode').textContent = label.productCode;
  document.getElementById('labelProductSpec').textContent = `${label.bagWeightKg} kg/袋`;
  document.getElementById('labelMfgDate').textContent = label.productionDate;
  document.getElementById('labelBatch').textContent = label.batchNumber;
  document.getElementById('labelExpiry').textContent = label.expiryDate;
  document.getElementById('labelBagSummary').textContent = `${bagCount} 袋 / ${netWeight} kg`;
  document.getElementById('labelBagMath').textContent = `${bagCount} 袋 × ${label.bagWeightKg} kg = ${netWeight} kg · ${isPartial ? `零头托（满托 ${label.capacity} 袋）` : '整托'}`;
  document.getElementById('labelWarehouseName').textContent = label.warehouseName;
  document.getElementById('labelLocation').textContent = `${label.locationCode} · ${label.temperatureZone}`;
  document.getElementById('labelQuality').textContent = qualityLabel;
  document.getElementById('labelQuality').classList.toggle('hold', label.qualityStatus !== 'RELEASED');
  document.getElementById('labelQualityDetail').textContent = `质检状态 ${label.qualityStatus}`;
  document.getElementById('labelQualityDetail').classList.toggle('hold', label.qualityStatus !== 'RELEASED');
  document.getElementById('labelReceipt').textContent = `收货 ${receiptNumber || label.receiptNumber || '—'}`;
  document.getElementById('labelSupplier').textContent = `供应商 ${document.getElementById('supplierName').value || '—'}`;
  drawBarcode(palletCode);
  drawQr(palletCode);
}

function setValueWithSmall(id, mainText, smallText = '') {
  const element = document.getElementById(id);
  element.replaceChildren(document.createTextNode(mainText));
  if (smallText) {
    const small = document.createElement('small');
    small.textContent = smallText;
    element.append(' ', small);
  }
}

function buildReceiptRequest() {
  const product = document.getElementById('productName').selectedOptions[0];
  const cachedHistory = batchHistory.get(
    `${product.dataset.code}|${document.getElementById('batchNumber').value.trim()}`
  );
  const selectedCapacity = Number(document.getElementById('bagsPerPallet').value);
  const mergeAllowed = cachedHistory?.partialPallet?.capacity === selectedCapacity;
  const mergeSelected = mergeAllowed &&
    document.querySelector('input[name="palletChoice"]:checked')?.value === 'merge';
  return {
    idempotencyKey: crypto.randomUUID(),
    purchaseOrderNumber: document.getElementById('purchaseOrder').value,
    supplierName: document.getElementById('supplierName').value.trim(),
    warehouseCode: document.getElementById('location').selectedOptions[0].dataset.warehouse,
    locationCode: document.getElementById('location').value,
    productCode: product.dataset.code,
    batchNumber: document.getElementById('batchNumber').value.trim(),
    productionDate: document.getElementById('productionDate').value,
    expiryDate: document.getElementById('expiryDate').value,
    arrivalWeight: Number(document.getElementById('arrivalWeight').value),
    weightUnit: document.getElementById('weightUnit').value.toUpperCase(),
    boxCount: Number(document.getElementById('boxCount').value) || 0,
    bagsPerBox: Number(document.getElementById('bagsPerBox').value),
    bagsPerPallet: Number(document.getElementById('bagsPerPallet').value),
    palletStrategy: mergeSelected ? 'MERGE_PARTIAL' : 'NEW_PALLETS'
  };
}

function refreshFromInputs() {
  const sequence = ++previewSequence;
  serverPreview = null;
  confirmedLabelLoaded = false;
  renderCalculation();
  window.clearTimeout(previewTimer);
  const calculation = getCalculation();
  if (!apiAuthorization || !calculation.valid) return;
  previewTimer = window.setTimeout(async () => {
    try {
      const response = await apiRequest('/inventory/receipts/preview', {
        method: 'POST',
        body: JSON.stringify(buildReceiptRequest())
      });
      if (sequence !== previewSequence) return;
      serverPreview = response;
      if (response.batchHistory) {
        batchHistory.set(`${response.productCode}|${response.batchNumber}`, response.batchHistory);
      }
      renderCalculation();
    } catch (error) {
      if (sequence !== previewSequence) return;
      document.getElementById('partialDetail').textContent = error.message;
      document.getElementById('confirmReceipt').disabled = true;
      setApiStatus('预览失败 · 点击重连');
    }
  }, 300);
}

function renderCalculation() {
  const local = getCalculation();
  const batchNumber = document.getElementById('batchNumber').value.trim();
  const product = document.getElementById('productName').selectedOptions[0];
  if (!product) return;
  const productCode = product.dataset.code;
  const history = batchHistory.get(`${productCode}|${batchNumber}`);
  const matches = Boolean(history);
  const capacity = Number(document.getElementById('bagsPerPallet').value);
  const partial = history?.partialPallet;
  const mergeAvailable = (serverPreview?.mergeAvailable ??
    (partial?.capacity === capacity)) && partial?.capacity === capacity;
  const mergeRadio = document.querySelector('input[name="palletChoice"][value="merge"]');
  const newRadio = document.querySelector('input[name="palletChoice"][value="new"]');
  mergeRadio.disabled = !mergeAvailable;
  if (!mergeAvailable) newRadio.checked = true;
  const mergeSelected = mergeAvailable && mergeRadio.checked;
  document.getElementById('batchMatch').hidden = !matches;
  document.getElementById('newBatchNote').hidden = matches;
  document.getElementById('mergeChoice').classList.toggle('selected', mergeSelected);
  document.getElementById('newPalletChoice').classList.toggle('selected', matches && !mergeSelected);
  document.getElementById('mergePreview').hidden = !mergeSelected;
  if (history) {
    setValueWithSmall('priorQuantity',
      `${new Intl.NumberFormat('zh-CN').format(history.previousBagCount)} 袋`,
      `· ${history.previousPalletCount} 托`);
    setValueWithSmall('batchLocation', history.locationCodes.join('、') || '—');
    if (partial) {
      const badge = document.createElement('em');
      badge.className = 'partial-badge';
      badge.textContent = '有零头托';
      document.getElementById('batchPalletStatus').replaceChildren(
        badge,
        document.createTextNode(` ${partial.bagCount} / ${partial.capacity} 袋`)
      );
      document.getElementById('mergeChoiceDetail').textContent =
        `托盘 ${partial.palletCode} · ${partial.locationCode}，优先补满`;
    } else {
      setValueWithSmall('batchPalletStatus', `${history.fullPalletCount} 整托`, '无零头托');
      document.getElementById('mergeChoiceDetail').textContent = '当前批次没有可合并的同规格零头托';
    }
  }
  document.getElementById('summaryProductName').textContent = product.textContent;
  document.getElementById('summaryLot').textContent = `批次 ${batchNumber || '—'}`;
  document.getElementById('summaryLocation').textContent =
    document.getElementById('location').selectedOptions[0].textContent;

  const confirmButton = document.getElementById('confirmReceipt');
  const labelButton = document.getElementById('previewLabel');
  if (!local.valid) {
    ['totalWeightDisplay', 'bagCountDisplay', 'fullPalletDisplay', 'partialPalletDisplay', 'totalPalletDisplay'].forEach((id) => {
      document.getElementById(id).textContent = '—';
    });
    document.getElementById('partialDetail').textContent = '请检查重量和包装规格';
    document.getElementById('quantitySubtext').textContent = '请输入有效重量、单袋净重和每托袋数';
    document.getElementById('mergeDetail').textContent = '请先填写有效的建托数量';
    confirmButton.disabled = true;
    labelButton.disabled = !confirmedLabelLoaded;
    return;
  }

  const localFullPallets = Math.floor(local.bags / local.bagsPerPallet);
  const localRemainder = local.bags % local.bagsPerPallet;
  const fullPallets = serverPreview?.fullPallets ?? localFullPallets;
  const remainder = serverPreview?.remainderBags ?? localRemainder;
  const mergedBags = mergeSelected ? (serverPreview?.bagsMergedToExistingPallet ?? 0) : 0;
  const afterMerge = mergeSelected
    ? (serverPreview?.remainderAfterMerge ?? remainder - mergedBags)
    : remainder;
  const totalPallets = serverPreview?.newPalletCount ??
    (fullPallets + (afterMerge > 0 ? 1 : 0));
  const bags = serverPreview?.bagCount ?? local.bags;
  const format = (number) => new Intl.NumberFormat('zh-CN', { maximumFractionDigits: 2 }).format(number);
  const enteredWeight = Number(document.getElementById('arrivalWeight').value);
  const weightUnitLabel = document.getElementById('weightUnit').value === 'ton' ? '吨' : 'kg';
  document.getElementById('totalWeightDisplay').innerHTML = `${format(enteredWeight)} <small>${weightUnitLabel}</small>`;
  document.getElementById('bagCountDisplay').innerHTML = `${format(bags)} <small>袋</small>`;
  document.getElementById('fullPalletDisplay').innerHTML = `${format(fullPallets)} <small>托</small>`;
  document.getElementById('partialPalletDisplay').innerHTML = `${afterMerge > 0 ? 1 : 0} <small>托</small>`;
  document.getElementById('partialDetail').textContent = afterMerge > 0 ? `余 ${afterMerge} 袋` : (mergeSelected && mergedBags > 0 ? '并入已有托' : '无零头');
  document.getElementById('totalPalletDisplay').innerHTML = `${format(totalPallets)} <small>托</small>`;
  document.getElementById('quantitySubtext').textContent = `${format(Number(document.getElementById('boxCount').value) || 0)} 箱 · ${format(local.bagWeight)} kg/袋 · ${local.bagsPerPallet} 袋/托`;
  document.getElementById('mergeDetail').textContent = mergedBags > 0
    ? `${partial.bagCount + mergedBags} / ${partial.capacity} 袋${partial.bagCount + mergedBags === partial.capacity ? '（补满）' : `（再可放 ${partial.capacity - partial.bagCount - mergedBags} 袋）`}`
    : '本次无零头袋可合并';
  confirmButton.disabled = !apiAuthorization || !serverPreview;
  labelButton.disabled = !confirmedLabelLoaded;
  if (!apiAuthorization) document.getElementById('partialDetail').textContent += ' · 请先连接后端';
}

fields.forEach((id) => document.getElementById(id).addEventListener('input', refreshFromInputs));
['weightUnit', 'productName', 'location', 'warehouse', 'purchaseOrder'].forEach((id) => document.getElementById(id).addEventListener('change', refreshFromInputs));
document.querySelectorAll('input[name="palletChoice"]').forEach((radio) => radio.addEventListener('change', refreshFromInputs));
['productionDate', 'expiryDate', 'supplierName'].forEach((id) => document.getElementById(id).addEventListener('input', refreshFromInputs));
['productionDate', 'expiryDate'].forEach((id) => document.getElementById(id).addEventListener('change', refreshFromInputs));
document.getElementById('productName').addEventListener('change', (event) => {
  const option = event.target.selectedOptions[0];
  document.getElementById('bagWeight').value = option.dataset.weight;
  document.getElementById('bagsPerBox').value = option.dataset.case;
  document.getElementById('bagsPerPallet').value = option.dataset.capacity;
  const defaultLocation = option.dataset.class === 'FL' ? 'FL-B-01' : 'A-03-02';
  document.getElementById('location').value = defaultLocation;
  document.getElementById('warehouse').value = document.getElementById('location').selectedOptions[0].dataset.warehouse;
  if (apiAuthorization) refreshFromInputs();
});
document.getElementById('location').addEventListener('change', (event) => {
  document.getElementById('warehouse').value = event.target.selectedOptions[0].dataset.warehouse;
});
document.getElementById('warehouse').addEventListener('change', (event) => {
  const firstLocation = Array.from(document.getElementById('location').options)
    .find((option) => option.dataset.warehouse === event.target.value);
  if (firstLocation) document.getElementById('location').value = firstLocation.value;
});

document.querySelectorAll('.nav-item[data-view]').forEach((item) => {
  item.addEventListener('click', () => {
    document.querySelectorAll('.nav-item[data-view]').forEach((nav) => nav.classList.remove('active'));
    item.classList.add('active');
    const names = { dashboard:'工作台', purchase:'采购管理', sales:'销售管理', inventory:'库存管理', quality:'质量检验', warehouse:'PDA上架 / 移库', operations:'盘点与跨仓调拨', finance:'财务管理', production:'生产管理', hr:'人力资源', projects:'项目管理' };
    const showReceiving = ['purchase', 'inventory'].includes(item.dataset.view);
    const showQuality = item.dataset.view === 'quality';
    const showPalletLocation = item.dataset.view === 'warehouse';
    const showOperations = item.dataset.view === 'operations';
    dashboardPanels.hidden = showReceiving || showQuality || showPalletLocation || showOperations;
    receivingView.hidden = !showReceiving;
    qualityView.hidden = !showQuality;
    palletLocationView.hidden = !showPalletLocation;
    inventoryOperationsView.hidden = !showOperations;
    document.getElementById('pageTitle').textContent = showReceiving ? '收货入库' : (names[item.dataset.view] === '工作台' ? '早上好，林晓' : names[item.dataset.view]);
    document.getElementById('pageSubtitle').textContent = showReceiving
      ? '采购到货登记、生产批次追溯与自动建托。'
      : showQuality
        ? '检验入库托盘并记录放行或拒收结果。'
        : showPalletLocation
          ? '扫描托盘与库位条码，完成同仓库上架或移库并留存操作记录。'
          : showOperations
            ? '盲盘调整库存并追溯差异；跨仓调拨采用源仓发出、目标仓逐托收货。'
            : names[item.dataset.view] === '工作台'
            ? '今天有 12 项待办事项需要您关注。'
            : `正在查看${names[item.dataset.view]}数据，业务状态已实时更新。`;
    document.querySelector('.sidebar').classList.remove('open');
    renderCalculation();
    if (showQuality) loadQualityView();
    if (showPalletLocation) loadPalletLocationView();
    if (showOperations) loadInventoryOperationsView();
  });
});

document.getElementById('openReceiving').addEventListener('click', () => {
  modal.classList.remove('open');
  document.querySelector('.nav-item[data-view="inventory"]').click();
});
document.getElementById('saveDraft').addEventListener('click', () => showToast('当前版本尚未包含草稿保存，请确认入库后再离开此页面'));
document.getElementById('confirmReceipt').addEventListener('click', async () => {
  const button = document.getElementById('confirmReceipt');
  if (!getCalculation().valid || !apiAuthorization || !serverPreview) return;
  button.disabled = true;
  let confirmation;
  try {
    confirmation = await apiRequest('/inventory/receipts', {
      method: 'POST',
      body: JSON.stringify(buildReceiptRequest())
    });
  } catch (error) {
    showToast(error.message || '收货入库失败');
    renderCalculation();
    return;
  }
  showToast(`收货入库已确认 · ${confirmation.receiptNumber}`);
  const targetPalletCode = confirmation.createdPalletCodes[0] || confirmation.mergedPalletCode;
  let labelReady = false;
  if (targetPalletCode) {
    try {
      const label = await apiRequest(`/inventory/pallets/${encodeURIComponent(targetPalletCode)}/label`);
      renderConfirmedLabel(
        label,
        confirmation.receiptNumber,
        confirmation.newPalletCount + (confirmation.mergedPalletCode ? 1 : 0)
      );
      labelReady = true;
    } catch (error) {
      showToast(`入库已成功；托盘标签读取失败：${error.message}`);
    }
  }
  try {
    const productCode = document.getElementById('productName').selectedOptions[0].dataset.code;
    const batchNumber = document.getElementById('batchNumber').value.trim();
    const lookup = await apiRequest(
      `/inventory/batches/${encodeURIComponent(productCode)}/${encodeURIComponent(batchNumber)}`
    );
    if (lookup.history) batchHistory.set(`${productCode}|${batchNumber}`, lookup.history);
  } catch (error) {
    showToast(`入库已成功；批次历史刷新失败：${error.message}`);
  }
  refreshFromInputs();
  confirmedLabelLoaded = labelReady;
  renderCalculation();
});
document.getElementById('previewLabel').addEventListener('click', () => document.getElementById('labelBackdrop').hidden = false);
document.getElementById('closeLabel').addEventListener('click', () => document.getElementById('labelBackdrop').hidden = true);
document.getElementById('labelBackdrop').addEventListener('click', (event) => {
  if (event.target === event.currentTarget) event.currentTarget.hidden = true;
});
document.getElementById('printLabel').addEventListener('click', () => window.print());

document.querySelector('.mobile-menu').addEventListener('click', () => document.querySelector('.sidebar').classList.toggle('open'));
document.addEventListener('keydown', (event) => {
  if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
    event.preventDefault();
    document.getElementById('globalSearch').focus();
  }
  if (event.key === 'Escape') {
    modal.classList.remove('open');
    closeApiModal();
    document.getElementById('labelBackdrop').hidden = true;
  }
});

renderCalculation();


// 页面打开即用 AureusERP 登录态连接：产品与库位读真实数据
(async () => {
  try {
    const [products, locations] = await Promise.all([
      apiRequest('/inventory/products'),
      apiRequest('/inventory/locations')
    ]);
    if (Array.isArray(locations)) { warehouseLocations = locations; populateReceivingLocations(locations); }
    if (Array.isArray(products) && products.length) populateProducts(products);
    setApiStatus('AureusERP 已连接', true);
    refreshFromInputs();
  } catch (error) {
    setApiStatus('未连接 · 请先登录后台');
    showToast(`连接 AureusERP 失败：${error.message}`);
  }
})();
