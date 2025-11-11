@extends('layouts.dashboard.app')

@section('title', 'Manajemen Meja - Restaurant Nabz')
@section('breadcrumb', 'Meja')
@section('page-title', 'Manajemen Meja')

@section('styles')
<style>
  .text-slate-700 { color: #334155 !important; }
  .text-slate-500 { color: #64748b !important; }
  .text-slate-400 { color: #94a3b8 !important; }
  .dark .text-white { color: #ffffff !important; }
  .dark .text-slate-400 { color: #94a3b8 !important; }

  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }

  .btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
  }

  .btn-secondary {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    color: #475569;
    transition: all 0.3s ease;
  }

  .btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    transform: translateY(-1px);
  }

  .btn-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }

  .btn-danger:hover {
    background: linear-gradient(135deg, #ff5252 0%, #e53e3e 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
  }

  .btn-success {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }

  .btn-success:hover {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 222, 128, 0.3);
  }

  .card-hover {
    transition: all 0.3s ease;
  }

  .card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  }

  .status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .status-tersedia {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    color: white;
  }

  .status-tidak-tersedia {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    color: white;
  }

  .table-visual {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .table-visual:hover {
    transform: scale(1.1);
  }

  .table-visual.selected {
    transform: scale(1.15);
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
  }

  .table-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
    font-size: 14px;
    border: 3px solid white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  .table-tersedia {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
  }

  .table-diisi {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    animation: pulse 2s infinite;
  }

  .table-tidak-tersedia {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
  }

  .action-btn.disabled {
    background: #9ca3af;
    cursor: not-allowed;
    opacity: 0.6;
  }

  .action-btn.disabled:hover {
    background: #9ca3af;
    transform: none;
  }

  .chair {
    position: absolute;
    width: 20px;
    height: 20px;
    background: #8b5cf6;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  .chair-top { top: 0; left: 50%; transform: translateX(-50%); }
  .chair-right { top: 50%; right: 0; transform: translateY(-50%); }
  .chair-bottom { bottom: 0; left: 50%; transform: translateX(-50%); }
  .chair-left { top: 50%; left: 0; transform: translateY(-50%); }
  .chair-top-left { top: 10px; left: 10px; }
  .chair-top-right { top: 10px; right: 10px; }
  .chair-bottom-left { bottom: 10px; left: 10px; }
  .chair-bottom-right { bottom: 10px; right: 10px; }

  .action-buttons {
    position: absolute;
    top: -10px;
    right: -10px;
    display: none;
    flex-direction: column;
    gap: 5px;
  }

  .table-visual.selected .action-buttons {
    display: flex;
  }

  .action-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    color: white;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  .action-btn:hover {
    transform: scale(1.1);
  }

  .action-btn.view { background: #3b82f6; }
  .action-btn.edit { background: #8b5cf6; }
  .action-btn.delete { background: #ef4444; }

  /* 25x25 layout grid */
  .layout-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    grid-template-rows: repeat(8, 1fr);
    gap: 0;
    width: 100%;
    max-width: 900px; /* keep chess cells from being too large */
    margin: 0 auto;   /* center inside card */
    padding: 10px;
    background: #ffffff;
    border: 1px solid #cbd5e1; /* outer border */
    border-radius: 8px;
  }
  .layout-grid.edit-mode .grid-table-marker { cursor: grab; }
  .layout-cell {
    position: relative;
    border-right: 1px solid #cbd5e1; /* cell grid lines */
    border-bottom: 1px solid #cbd5e1;
    border-radius: 0;
    background: #f9fafb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #475569;
    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease;
    user-select: none;
    /* make square cells that scale with width */
    aspect-ratio: 1 / 1;
  }
  .layout-cell.empty:hover { background: #e6fffb; }
  .layout-cell.occupied { background: #fee2e2; }
  .layout-cell .badge { position: absolute; top: 2px; right: 2px; font-size: 10px; }

  /* table marker inside a cell */
  .grid-table-marker {
    width: 70%;
    height: 70%;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  }
  .grid-table-tersedia { background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); }
  .grid-table-diisi { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
  .grid-table-tidak { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

  /* mini chairs inside grid cell */
  .mini-chair {
    position: absolute;
    width: 8px;
    height: 8px;
    background: #8b5cf6;
    border-radius: 50%;
    border: 1px solid #ffffff;
    box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    pointer-events: none; /* don't block drag */
  }
  .mini-top { top: 2px; left: 50%; transform: translateX(-50%); }
  .mini-right { right: 2px; top: 50%; transform: translateY(-50%); }
  .mini-bottom { bottom: 2px; left: 50%; transform: translateX(-50%); }
  .mini-left { left: 2px; top: 50%; transform: translateY(-50%); }
  .mini-top-left { top: 3px; left: 3px; }
  .mini-top-right { top: 3px; right: 3px; }
  .mini-bottom-left { bottom: 3px; left: 3px; }
  .mini-bottom-right { bottom: 3px; right: 3px; }

  /* action icons inside grid cell */
  .cell-actions {
    position: absolute;
    top: 2px;
    right: 2px;
    display: none;
    gap: 4px;
  }
  .layout-cell.selected .cell-actions { display: flex; }
  .cell-action-btn {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 10px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    cursor: pointer;
  }
  .cell-action-edit { background: #8b5cf6; }
  .cell-action-del { background: #ef4444; }
  .cell-action-move { background: #3b82f6; }

  .legend { display:flex; gap:12px; align-items:center; }
  .legend .item { display:flex; gap:6px; align-items:center; font-size: 12px; color:#64748b; }
  .legend .swatch { width:14px; height:14px; border-radius:4px; border:1px solid #e2e8f0; }

  .empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
  }

  /* SweetAlert2 Custom Styles */
  .swal2-popup-custom {
    border-radius: 20px !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    backdrop-filter: blur(10px) !important;
  }

  .swal2-confirm-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
    transition: all 0.3s ease !important;
  }

  .swal2-confirm-custom:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5) !important;
  }

  .swal2-cancel-custom {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
    transition: all 0.3s ease !important;
  }

  .swal2-cancel-custom:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.5) !important;
  }

  .swal2-title-custom {
    margin-bottom: 0 !important;
  }

  /* SweetAlert2 Button Container */
  .swal2-actions {
    margin-top: 30px !important;
    gap: 12px !important;
  }

  /* SweetAlert2 Input Focus */
  .swal2-input:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
  }
</style>
@endsection

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <h1 class="mb-2 text-3xl font-bold text-slate-800 dark:text-white">Manajemen Meja</h1>
        <p class="text-lg text-white dark:text-white">Kelola meja restoran Anda dengan mudah</p>
      </div>
      <div class="flex flex-col gap-3 sm:flex-row">
        <button type="button" id="addModeBtn" onclick="toggleAddMode()" class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold shadow-lg btn-primary rounded-xl">
          <i class="mr-2 fas fa-plus"></i>
          Tambah Meja Baru
        </button>
      </div>
    </div>
  </div>

  <!-- Success/Error Messages -->
  @if (session('success'))
    <div class="p-4 mb-6 border-l-4 border-green-400 rounded-lg shadow-sm bg-green-50">
      <div class="flex items-center">
        <i class="mr-3 text-lg text-green-500 fas fa-check-circle"></i>
        <div class="flex-1">
          <p class="font-medium text-green-800">{{ session('success') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.parentElement.style.display='none'" class="ml-4 text-xl font-bold text-green-600 cursor-pointer hover:text-green-800">&times;</button>
      </div>
    </div>
  @endif

  @if (session('failed'))
    <div class="p-4 mb-6 border-l-4 border-red-400 rounded-lg shadow-sm bg-red-50">
      <div class="flex items-center">
        <i class="mr-3 text-lg text-red-500 fas fa-exclamation-circle"></i>
        <div class="flex-1">
          <p class="font-medium text-red-800">{{ session('failed') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.parentElement.style.display='none'" class="ml-4 text-xl font-bold text-red-600 cursor-pointer hover:text-red-800">&times;</button>
      </div>
    </div>
  @endif

  <!-- Meja Visual Card -->
  <div class="overflow-hidden bg-white border shadow-xl dark:bg-slate-800 rounded-2xl border-slate-200 dark:border-slate-700 card-hover">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
      <h3 class="flex items-center text-lg font-semibold text-slate-800 dark:text-white">
        <i class="mr-2 text-blue-500 fas fa-chair"></i>
        Denah Meja Restoran
      </h3>
      <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Klik meja untuk melihat aksi yang tersedia</p>
    </div>

    <div class="px-6 py-4 bg-white border-b border-slate-200 dark:border-slate-700">
      <div class="legend">
        <div class="item"><span class="swatch" style="background:#e2e8f0"></span> Grid</div>
        <div class="item"><span class="swatch" style="background:#ecfdf5;border-color:#22c55e"></span> Kosong (mode tambah)</div>
        <div class="item"><span class="swatch" style="background:#fee2e2;border-color:#f43f5e"></span> Terisi</div>
      </div>
    </div>

    <div id="layoutGrid" class="layout-grid"></div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const GRID_COLS = 12;
const GRID_ROWS = 8;
const occupiedMap = new Map();
@foreach($mejas as $meja)
  @if(!is_null($meja->grid_x) && !is_null($meja->grid_y))
    occupiedMap.set("{{ $meja->grid_x }}_{{ $meja->grid_y }}", {
      id: {{ $meja->id }},
      number: `{{ $meja->nomer_meja }}`,
      status: `{{ $meja->status }}`,
      kursi: {{ (int) $meja->kursi }}
    });
          @endif
@endforeach

let addMode = false;
let editLayoutMode = false;
let selectedMoveId = null;

function buildGrid() {
  const grid = document.getElementById('layoutGrid');
  if (!grid) return;
  grid.innerHTML = '';
  // toggle CSS class for edit mode
  if (editLayoutMode) grid.classList.add('edit-mode'); else grid.classList.remove('edit-mode');
  for (let y = 0; y < GRID_ROWS; y++) {
    for (let x = 0; x < GRID_COLS; x++) {
      const key = `${x}_${y}`;
      const cell = document.createElement('div');
      cell.className = 'layout-cell';
      cell.dataset.x = x;
      cell.dataset.y = y;

      // chessboard background alternate
      if ((x + y) % 2 === 0) {
        cell.style.background = '#f8fafc';
      } else {
        cell.style.background = '#f1f5f9';
      }

      if (occupiedMap.has(key)) {
        const meja = occupiedMap.get(key);
        cell.classList.add('occupied');
        const cls = meja.status === 'tersedia' ? 'grid-table-tersedia' : (meja.status === 'diisi' ? 'grid-table-diisi' : 'grid-table-tidak');
        const seatCount = parseInt(meja.kursi || 4);
        const chairs = [];
        const add = (c) => chairs.push(`<div class=\"mini-chair ${c}\"></div>`);
        if (seatCount === 2) { add('mini-top'); add('mini-bottom'); }
        else if (seatCount === 4) { add('mini-top'); add('mini-right'); add('mini-bottom'); add('mini-left'); }
        else if (seatCount === 6) { add('mini-top'); add('mini-top-left'); add('mini-top-right'); add('mini-bottom'); add('mini-bottom-left'); add('mini-bottom-right'); }
        else { add('mini-top'); add('mini-top-left'); add('mini-top-right'); add('mini-right'); add('mini-bottom'); add('mini-bottom-left'); add('mini-bottom-right'); add('mini-left'); }
        const actions = meja.status === 'diisi' ? '' : `
          <div class=\"cell-actions\">
            <div class=\"cell-action-btn cell-action-edit\" data-action=\"edit\" title=\"Edit\"><i class=\"fas fa-pen\"></i></div>
            <div class=\"cell-action-btn cell-action-del\" data-action=\"delete\" title=\"Hapus\"><i class=\"fas fa-trash\"></i></div>
            <div class=\"cell-action-btn cell-action-move\" data-action=\"move\" title=\"Pindahkan (Edit Layout)\"><i class=\"fas fa-arrows-alt\"></i></div>
          </div>
        `;
        cell.innerHTML = `${chairs.join('')}<div class=\"grid-table-marker ${cls}\" draggable=\"true\">${meja.number}</div>${actions}`;
        cell.title = `Meja ${meja.number}`;
        // select to show inline icons
        cell.addEventListener('click', (e) => {
          document.querySelectorAll('.layout-cell').forEach(c => c.classList.remove('selected'));
          cell.classList.add('selected');
          const act = e.target.closest('[data-action]');
          if (act) {
            if (meja.status === 'diisi') { e.stopPropagation(); return; }
            const type = act.getAttribute('data-action');
            if (type === 'edit') {
              editTable(meja.id, { nomer_meja: meja.number, kursi: meja.kursi, status: meja.status });
            } else if (type === 'delete') {
              deleteMeja(meja.id);
            } else if (type === 'move') {
              // Activate edit layout for ONLY this meja
              editLayoutMode = true;
              selectedMoveId = meja.id;
              buildGrid();
              // Give a hint
              Swal.fire({
                toast: true,
                position: 'top-end',
                timer: 1500,
                showConfirmButton: false,
                icon: 'info',
                title: 'Drag meja ke sel kosong untuk memindahkan'
              });
            }
            e.stopPropagation();
          }
        });
        // drag to move in edit layout mode
        cell.draggable = editLayoutMode && meja.status !== 'diisi' && selectedMoveId === meja.id;
        cell.addEventListener('dragstart', (e) => {
          if (!editLayoutMode || meja.status === 'diisi' || selectedMoveId !== meja.id) return e.preventDefault();
          e.dataTransfer.setData('text/plain', JSON.stringify({ fromX: x, fromY: y, id: meja.id }));
        });
        // also enable drag from marker
        const marker = cell.querySelector('.grid-table-marker');
        if (marker) {
          marker.addEventListener('dragstart', (e) => {
            if (!editLayoutMode || meja.status === 'diisi' || selectedMoveId !== meja.id) return e.preventDefault();
            e.dataTransfer.setData('text/plain', JSON.stringify({ fromX: x, fromY: y, id: meja.id }));
          });
        }
        if (addMode || (editLayoutMode && selectedMoveId !== null && selectedMoveId !== meja.id)) {
          cell.style.background = '#fee2e2';
          cell.style.outline = '2px solid #ef4444';
          cell.style.outlineOffset = '-1px';
        }
      } else {
        cell.classList.add('empty');
        if (addMode || (editLayoutMode && selectedMoveId !== null)) {
          cell.style.outline = '2px solid #22c55e';
          cell.style.outlineOffset = '-1px';
          cell.style.background = '#ecfdf5';
        }
        cell.addEventListener('click', () => onEmptyCellClick(x, y));
        cell.addEventListener('dragover', (e) => {
          if (!editLayoutMode || selectedMoveId === null) return;
          e.preventDefault();
        });
        cell.addEventListener('drop', (e) => {
          if (!editLayoutMode || selectedMoveId === null) return;
          e.preventDefault();
          const payload = JSON.parse(e.dataTransfer.getData('text/plain'));
          updatePosition(payload.id, x, y);
        });
      }

      grid.appendChild(cell);
    }
  }
}

function toggleAddMode() {
  addMode = !addMode;
  if (addMode) {
    editLayoutMode = false;
    const b = document.getElementById('addModeBtn');
    if (b) { b.innerHTML = '<i class="mr-2 fas fa-times"></i> Keluar Mode Tambah'; }
  } else {
    const b = document.getElementById('addModeBtn');
    if (b) { b.innerHTML = '<i class="mr-2 fas fa-plus"></i> Tambah Meja Baru'; }
  }
  buildGrid();
}

function toggleEditLayout() {
  editLayoutMode = !editLayoutMode;
  addMode = false;
  buildGrid();
}

function onEmptyCellClick(x, y) {
  if (!addMode) return;
  Swal.fire({
    title: '<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Tambah Meja</div>',
    html: `
      <div style="display: flex; gap: 30px; margin-top: 20px;">
        <!-- Preview Section -->
        <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f8fafc; border-radius: 16px; padding: 30px; border: 2px solid #e2e8f0;">
          <h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-bottom: 20px;">Preview Meja</h3>
          <div id="addTablePreview" style="position: relative; width: 120px; height: 120px; margin: 20px;">
            <!-- Chairs will be dynamically added here -->
            <div id="addPreviewTable" style="width: 80px; height: 80px; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; font-size: 14px; border: 3px solid white; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);">
              --
              </div>
          </div>
          <div style="text-align: center; margin-top: 15px;">
            <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Status:</div>
            <div id="addStatusPreview" style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); color: white;">Tersedia</div>
        </div>
            </div>

        <!-- Form Section -->
        <div style="flex: 1;">
          <form id="addTableForm" style="display: flex; flex-direction: column; gap: 20px;">
            <div>
              <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Nomor Meja</label>
              <input type="text" id="f_nomer"
                     style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff;"
                     onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                     onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                     oninput="updateAddPreview()"
                     placeholder="Nomor Meja" required>
          </div>
            <div>
              <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Jumlah Kursi</label>
              <select id="f_kursi"
                      style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;"
                      onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                      onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                      onchange="updateAddPreview()" required>
                <option value="2">2 Kursi</option>
                <option value="4">4 Kursi</option>
                <option value="6">6 Kursi</option>
                <option value="8">8 Kursi</option>
              </select>
        </div>
            <div>
              <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Status</label>
              <select id="f_status"
                      style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;"
                      onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                      onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                      onchange="updateAddPreview()" required>
                <option value="tersedia">Tersedia</option>
                <option value="tidak_tersedia">Tidak Tersedia</option>
              </select>
    </div>
          </form>
  </div>
</div>
    `,
    showCancelButton: true,
    confirmButtonText: '<span style="font-weight:600;">Simpan</span>',
    cancelButtonText: '<span style="font-weight:600;">Batal</span>',
    width: '720px',
    padding: '30px',
    customClass: {
      popup: 'swal2-popup-custom',
      confirmButton: 'swal2-confirm-custom',
      cancelButton: 'swal2-cancel-custom',
      title: 'swal2-title-custom'
    },
    buttonsStyling: false,
    didOpen: () => {
      setTimeout(() => updateAddPreview(), 100);
    },
    preConfirm: () => {
      const nomer = document.getElementById('f_nomer').value.trim();
      const kursi = document.getElementById('f_kursi').value;
      const status = document.getElementById('f_status').value;
      if (!nomer) {
        Swal.showValidationMessage('Nomor meja wajib diisi');
        return false;
      }
      const form = new FormData();
      form.append('nomer_meja', nomer);
      form.append('kursi', kursi);
      form.append('status', status);
      form.append('grid_x', x);
      form.append('grid_y', y);
      return fetch('{{ route('meja.store') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
        body: form
      }).then(r => {
        if (!r.ok) throw new Error('Gagal menyimpan');
        return r.text();
      }).catch(err => {
        Swal.showValidationMessage(err.message);
      });
    }
  }).then(res => {
    if (res.isConfirmed) {
      window.location.reload();
    }
  });
}

// Update add modal preview (mirrors edit preview)
function updateAddPreview() {
  const nomer = document.getElementById('f_nomer').value.trim();
  const kursi = parseInt(document.getElementById('f_kursi').value);
  const status = document.getElementById('f_status').value;

  const previewTable = document.getElementById('addPreviewTable');
  if (previewTable) {
    previewTable.textContent = nomer || '--';
    previewTable.style.background = (status === 'tersedia')
      ? 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)'
      : 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
  }

  const statusPreview = document.getElementById('addStatusPreview');
  if (statusPreview) {
    statusPreview.textContent = (status === 'tersedia') ? 'Tersedia' : 'Tidak Tersedia';
    statusPreview.style.background = (status === 'tersedia')
      ? 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)'
      : 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
  }

  // Chairs
  const tablePreview = document.getElementById('addTablePreview');
  if (tablePreview) {
    const existing = tablePreview.querySelectorAll('.preview-chair');
    existing.forEach(e => e.remove());
    const addChair = (cls) => {
      const c = document.createElement('div');
      c.className = 'preview-chair';
      c.style.cssText = `position:absolute;width:20px;height:20px;background:#8b5cf6;border-radius:50%;border:2px solid white;box-shadow:0 2px 4px rgba(0,0,0,0.2);`;
      switch(cls){
        case 'top': c.style.top='0'; c.style.left='50%'; c.style.transform='translateX(-50%)'; break;
        case 'right': c.style.top='50%'; c.style.right='0'; c.style.transform='translateY(-50%)'; break;
        case 'bottom': c.style.bottom='0'; c.style.left='50%'; c.style.transform='translateX(-50%)'; break;
        case 'left': c.style.top='50%'; c.style.left='0'; c.style.transform='translateY(-50%)'; break;
        case 'top-left': c.style.top='10px'; c.style.left='10px'; break;
        case 'top-right': c.style.top='10px'; c.style.right='10px'; break;
        case 'bottom-left': c.style.bottom='10px'; c.style.left='10px'; break;
        case 'bottom-right': c.style.bottom='10px'; c.style.right='10px'; break;
      }
      tablePreview.appendChild(c);
    };
    if (kursi === 2) { addChair('top'); addChair('bottom'); }
    else if (kursi === 4) { addChair('top'); addChair('right'); addChair('bottom'); addChair('left'); }
    else if (kursi === 6) { addChair('top'); addChair('top-left'); addChair('top-right'); addChair('bottom'); addChair('bottom-left'); addChair('bottom-right'); }
    else { addChair('top'); addChair('top-left'); addChair('top-right'); addChair('right'); addChair('bottom'); addChair('bottom-left'); addChair('bottom-right'); addChair('left'); }
  }
}

function updatePosition(id, x, y) {
  const form = new FormData();
  form.append('grid_x', x);
  form.append('grid_y', y);
  fetch(`{{ url('/dashboard/meja') }}/${id}/position`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'X-HTTP-Method-Override': 'PATCH'
    },
    body: form
  }).then(r => {
    if (!r.ok) throw new Error('Gagal memindahkan meja');
    return r.json();
  }).then(() => window.location.reload())
  .catch(err => Swal.fire('Gagal', err.message, 'error'));
}

document.addEventListener('DOMContentLoaded', buildGrid);

// Actions modal for a table (Edit / Delete)
function openTableActions(meja) {
  Swal.fire({
    title: `Meja ${meja.number}`,
    showDenyButton: true,
    showCancelButton: true,
    confirmButtonText: 'Edit',
    denyButtonText: 'Hapus',
    cancelButtonText: 'Tutup',
  }).then((result) => {
    if (result.isConfirmed) {
      editTable(meja.id, { nomer_meja: meja.number, kursi: meja.kursi, status: meja.status });
    } else if (result.isDenied) {
      Swal.fire({
        icon: 'warning',
        title: 'Hapus Meja?',
        text: `Anda yakin ingin menghapus meja ${meja.number}?`,
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then((res) => {
        if (res.isConfirmed) {
          deleteMeja(meja.id);
        }
      });
    }
  });
}

function deleteMeja(id) {
  const form = new FormData();
  fetch(`{{ url('/dashboard/meja') }}/${id}`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'X-HTTP-Method-Override': 'DELETE'
    },
    body: form
  }).then(r => {
    if (!r.ok) throw new Error('Gagal menghapus meja');
    return r.text();
  }).then(() => window.location.reload())
  .catch(err => Swal.fire('Gagal', err.message, 'error'));
}
function selectTable(element) {
    // Hapus class selected dari semua meja
    document.querySelectorAll('.table-visual').forEach(table => {
        table.classList.remove('selected');
    });

    // Tambah class selected ke meja yang diklik
    element.classList.add('selected');
}

// Klik di luar meja untuk deselect
document.addEventListener('click', function(event) {
    if (!event.target.closest('.table-visual')) {
        document.querySelectorAll('.table-visual').forEach(table => {
            table.classList.remove('selected');
        });
    }
});

// Prevent form submission when clicking action buttons
document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();                            
    });
});

// Function to edit table
function editTable(tableId, currentData) {
    Swal.fire({
        title: '<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Edit Meja</div>',
        html: `
            <div style="display: flex; gap: 30px; margin-top: 20px;">
                <!-- Preview Section -->
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f8fafc; border-radius: 16px; padding: 30px; border: 2px solid #e2e8f0;">
                    <h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-bottom: 20px;">Preview Meja</h3>
                    <div id="tablePreview" style="position: relative; width: 120px; height: 120px; margin: 20px;">
                        <!-- Chairs will be dynamically added here -->
                        <div id="previewTable" style="width: 80px; height: 80px; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; font-size: 14px; border: 3px solid white; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);">
                            ${currentData.nomer_meja}
                        </div>
                    </div>
                    <div style="text-align: center; margin-top: 15px;">
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Status:</div>
                        <div id="statusPreview" style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); color: white;">
                            ${currentData.status == 'tersedia' ? 'Tersedia' : 'Tidak Tersedia'}
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <div style="flex: 1;">
                    <form id="editTableForm" style="display: flex; flex-direction: column; gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Nomor Meja</label>
                            <input type="text" id="nomer_meja" name="nomer_meja" value="${currentData.nomer_meja}"
                                   style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #f8fafc; color: #6b7280;"
                                   readonly>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Jumlah Kursi</label>
                            <select id="kursi" name="kursi"
                                    style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;"
                                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                    onchange="updatePreview()"
                                    required>
                                <option value="2" ${currentData.kursi == 2 ? 'selected' : ''}>2 Kursi</option>
                                <option value="4" ${currentData.kursi == 4 ? 'selected' : ''}>4 Kursi</option>
                                <option value="6" ${currentData.kursi == 6 ? 'selected' : ''}>6 Kursi</option>
                                <option value="8" ${currentData.kursi == 8 ? 'selected' : ''}>8 Kursi</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Status</label>
                            <select id="status" name="status"
                                    style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;"
                                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                    onchange="updatePreview()"
                                    required>
                                <option value="tersedia" ${currentData.status == 'tersedia' ? 'selected' : ''}>Tersedia</option>
                                <option value="tidak_tersedia" ${currentData.status == 'tidak_tersedia' ? 'selected' : ''}>Tidak Tersedia</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<span style="font-weight: 600;">Simpan Perubahan</span>',
        cancelButtonText: '<span style="font-weight: 600;">Batal</span>',
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#ef4444',
        width: '720px',
        padding: '30px',
        customClass: {
            popup: 'swal2-popup-custom',
            confirmButton: 'swal2-confirm-custom',
            cancelButton: 'swal2-cancel-custom',
            title: 'swal2-title-custom'
        },
        buttonsStyling: false,
        didOpen: () => {
            // Initialize preview with current data
            setTimeout(() => {
                updatePreview();
            }, 100);
        },
        preConfirm: () => {
            const form = document.getElementById('editTableForm');
            const formData = new FormData();

            // Only add the fields that should be updated
            formData.append('kursi', document.getElementById('kursi').value);
            formData.append('status', document.getElementById('status').value);

            return fetch(`{{ url('/dashboard/meja') }}/${tableId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-HTTP-Method-Override': 'PUT'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error(`Server error: ${response.status} - ${text}`);
                    });
                }
                return response.text();
            })
            .then(result => {
                // Reload page to show updated data
                window.location.reload();
            })
            .catch(error => {
                Swal.showValidationMessage(`Update failed: ${error.message}`);
            });
        }
    });
}

// Function to update preview in real-time
function updatePreview() {
    const nomerMeja = document.getElementById('nomer_meja').value;
    const kursi = parseInt(document.getElementById('kursi').value);
    const status = document.getElementById('status').value;

    // Update table number
    const previewTable = document.getElementById('previewTable');
    if (previewTable) {
        previewTable.textContent = nomerMeja;
    }

    // Update table color based on status
    if (previewTable) {
        if (status === 'tersedia') {
            previewTable.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
        } else {
            previewTable.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
        }
    }

    // Update status preview
    const statusPreview = document.getElementById('statusPreview');
    if (statusPreview) {
        if (status === 'tersedia') {
            statusPreview.textContent = 'Tersedia';
            statusPreview.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
        } else {
            statusPreview.textContent = 'Tidak Tersedia';
            statusPreview.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
        }
    }

    // Update chairs
    const tablePreview = document.getElementById('tablePreview');
    if (tablePreview) {
        // Remove existing chairs
        const existingChairs = tablePreview.querySelectorAll('.preview-chair');
        existingChairs.forEach(chair => chair.remove());

        // Add new chairs based on kursi count
        if (kursi === 2) {
            addPreviewChair('top');
            addPreviewChair('bottom');
        } else if (kursi === 4) {
            addPreviewChair('top');
            addPreviewChair('right');
            addPreviewChair('bottom');
            addPreviewChair('left');
        } else if (kursi === 6) {
            addPreviewChair('top');
            addPreviewChair('top-left');
            addPreviewChair('top-right');
            addPreviewChair('bottom');
            addPreviewChair('bottom-left');
            addPreviewChair('bottom-right');
        } else if (kursi === 8) {
            addPreviewChair('top');
            addPreviewChair('top-left');
            addPreviewChair('top-right');
            addPreviewChair('right');
            addPreviewChair('bottom');
            addPreviewChair('bottom-left');
            addPreviewChair('bottom-right');
            addPreviewChair('left');
        }
    }
}

// Function to add preview chair
function addPreviewChair(position) {
    const tablePreview = document.getElementById('tablePreview');
    if (tablePreview) {
        const chair = document.createElement('div');
        chair.className = 'preview-chair';
        chair.style.cssText = `
            position: absolute;
            width: 20px;
            height: 20px;
            background: #8b5cf6;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        `;

        // Position the chair
        switch(position) {
            case 'top':
                chair.style.top = '0';
                chair.style.left = '50%';
                chair.style.transform = 'translateX(-50%)';
                break;
            case 'right':
                chair.style.top = '50%';
                chair.style.right = '0';
                chair.style.transform = 'translateY(-50%)';
                break;
            case 'bottom':
                chair.style.bottom = '0';
                chair.style.left = '50%';
                chair.style.transform = 'translateX(-50%)';
                break;
            case 'left':
                chair.style.top = '50%';
                chair.style.left = '0';
                chair.style.transform = 'translateY(-50%)';
                break;
            case 'top-left':
                chair.style.top = '10px';
                chair.style.left = '10px';
                break;
            case 'top-right':
                chair.style.top = '10px';
                chair.style.right = '10px';
                break;
            case 'bottom-left':
                chair.style.bottom = '10px';
                chair.style.left = '10px';
                break;
            case 'bottom-right':
                chair.style.bottom = '10px';
                chair.style.right = '10px';
                break;
        }

        tablePreview.appendChild(chair);
    }
}
</script>
@endsection
