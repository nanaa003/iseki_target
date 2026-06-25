<?php $__env->startSection('entrance', 'entrance-scaleUp'); ?>
<?php $__env->startSection('style'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tui-color-picker/tui-color-picker.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tui-image-editor/tui-image-editor.css')); ?>">
<style>
    .done-row td {
        background-color: #4DA8DA !important;
        color: white !important;
    }
    .text-primary {
        color: #e91e63 !important;
    }
    .btn-primary {
        background-color: #e91e63;
        border-color: #e91e63;
    }
    .btn-primary:hover {
        background-color: #c2185b;
        border-color: #c2185b;
    }
    .step-indicator {
        display: flex;
        flex-direction: column;
        align-items: center;
        opacity: 0.4;
    }
    .step-indicator.active {
        opacity: 1;
    }
    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e91e63;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 4px;
    }
    .step-text {
        font-size: 0.8rem;
        color: #555;
    }
    .step-line {
        flex: 1;
        height: 2px;
        background: #ccc;
        align-self: center;
        margin: 0 10px;
        margin-bottom: 18px;
    }
    /* TUI Editor */
    #tui-editor-container {
        height: calc(100vh - 120px);
        min-height: 0;
    }
    #tui-image-editor {
        width: 100%;
        height: 100%;
    }
    .tie-btn-history, .tie-btn-reset, .tie-btn-deleteAll, .tie-color-fill, .triangle, .circle, .tie-icon-add-button, .tui-image-editor-partition {
        display: none !important;
    }
    #custom-tui-toolbar .btn {
        padding: 0.6rem 0.8rem;
        font-size: 1.2rem;
        min-width: 48px;
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
    #custom-tui-toolbar .btn i { font-size: 1.3rem; }
    #custom-tui-toolbar .btn-success, #custom-tui-toolbar .btn-secondary {
        padding: 0.6rem 1rem;
        font-size: 1rem;
        min-width: auto;
        min-height: 40px;
    }
    #viewTemuanModal .modal-body { font-size: 1.25rem; }
    #viewTemuanModal .modal-title { font-size: 1.6rem; font-weight: bold; }
    #viewTemuanModal .form-label { font-size: 1.35rem; font-weight: bold; }
    #viewTemuanModal .btn { font-size: 1.2rem; }
    #viewTemuanModal p, #viewTemuanModal span, #viewTemuanModal input, #viewTemuanModal textarea, #viewTemuanModal .input-group-text { font-size: 1.3rem; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid pt-4">
    <div class="card shadow mb-4" style="border-radius: 12px; border: 0;">
        <div class="card-header py-3 bg-white d-flex flex-column align-items-start" style="border-bottom: 1px solid #f0e6ea; border-radius: 12px 12px 0 0;">
            <h4 class="m-0 font-weight-bold text-primary mb-2">Data Temuan</h4>

            <div class="d-flex align-items-start align-items-md-center justify-content-between flex-column flex-md-row gap-3 w-100">
                <div class="d-flex align-items-center gap-2">
                    <select id="filterCategory" class="form-select form-select-sm" style="min-width: 150px;">
                        <option value="">Semua Kategori</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->Id_Category); ?>"><?php echo e($c->Name_Category); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <select id="filterStatus" class="form-select form-select-sm" style="min-width: 130px;">
                        <option value="">Semua Status</option>
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTemuanModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Temuan
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered datatable" width="100%" cellspacing="0" id="example">
                    <thead style="background-color: #fdf2f8; color: #e91e63;">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Penemu</th>
                            <th class="py-3 px-4">Foto Temuan</th>
                            <th class="py-3 px-4">Hasil Temuan</th>
                            <th class="py-3 px-4">Foto Perbaikan</th>
                            <th class="py-3 px-4">Hasil Perbaikan</th>
                            <th class="py-3 px-4">PIC Proses</th>
                            <th class="py-3 px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $temuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $temuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e($temuan->Status == 'closed' ? 'done-row' : ''); ?>" data-category="<?php echo e($temuan->Id_Category); ?>" data-status="<?php echo e($temuan->Status); ?>">
                            <td class="py-3 px-4"><?php echo e($loop->iteration); ?></td>
                            <td class="py-3 px-4 text-primary font-weight-bold">
                                <div style="max-height: 100px; overflow-y: auto;">
                                    <b><?php echo e($temuan->NIK_Penemu ? $temuan->NIK_Penemu : '-'); ?></b>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <?php if($temuan->Path_Photo_Temuan_1): ?>
                                <img src="<?php echo e(asset('uploads/' . $temuan->Path_Photo_Temuan_1)); ?>" style="max-height:80px; object-fit: cover;" class="img-thumbnail">
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4"><?php echo e(Str::limit($temuan->Desc_Temuan, 60)); ?></td>
                            <td class="py-3 px-4">
                                <?php if($temuan->Path_Photo_Improvement_1): ?>
                                <img src="<?php echo e(asset('uploads/' . $temuan->Path_Photo_Improvement_1)); ?>" style="max-height:80px; object-fit: cover;" class="img-thumbnail">
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4"><?php echo e(Str::limit($temuan->Desc_Improvement, 60)); ?></td>
                            <td class="py-3 px-4">
                                <div style="max-height: 100px; overflow-y: auto;">
                                    <?php if($temuan->NIK_PIC_Proses): ?>
                                    <span class="badge bg-info text-white"><?php echo e($temuan->NIK_PIC_Proses); ?></span>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-success me-1 view-temuan" data-bs-toggle="modal"
                                    data-bs-target="#viewTemuanModal" data-index="<?php echo e($index); ?>"
                                    data-id="<?php echo e($temuan->Id_Temuan); ?>"
                                    data-nama-penemu="<?php echo e($temuan->NIK_Penemu ?: '-'); ?>"
                                    data-foto-temuan="<?php echo e($temuan->Path_Photo_Temuan_1); ?>"
                                    data-desc-temuan="<?php echo e($temuan->Desc_Temuan); ?>"
                                    data-foto-update="<?php echo e($temuan->Path_Photo_Improvement_1); ?>"
                                    data-desc-update="<?php echo e($temuan->Desc_Improvement); ?>"
                                    data-status="<?php echo e($temuan->Status); ?>"
                                    data-pic-proses-nik="<?php echo e($temuan->NIK_PIC_Proses); ?>"
                                    data-category-id="<?php echo e($temuan->Id_Category); ?>"
                                    data-iteration="<?php echo e($loop->iteration); ?>">
                                    <i class="bi bi-eye"></i> View
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteTemuan(<?php echo e($temuan->Id_Temuan); ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Temuan (2 Step) -->
<div class="modal fade" id="addTemuanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 12px; box-shadow: 0 4px 20px rgba(233, 30, 99, 0.15); border: 0;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-primary">Tambah Temuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0 mt-3">
                <!-- Progress Steps -->
                <div class="d-flex justify-content-center mb-4">
                    <div class="step-indicator active" id="step-ind-1">
                        <span class="step-number">1</span>
                        <span class="step-text">Input NIK</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step-indicator" id="step-ind-2">
                        <span class="step-number">2</span>
                        <span class="step-text">Upload Temuan</span>
                    </div>
                </div>

                <!-- Step 1: Input NIK -->
                <div id="add-step-1">
                    <div class="mb-3">
                        <label class="form-label fw-bold">NIK Penemu</label>
                        <div class="input-group">
                            <input type="text" id="inputNikPenemu" class="form-control form-control-lg" placeholder="Ketik NIK atau nama karyawan..." autocomplete="off">
                        </div>
                        <small class="form-text text-muted">Ketik NIK atau nama untuk mencari, lalu pilih dari daftar</small>
                    </div>

                    <div id="nikSearchResults" class="list-group mb-3" style="max-height: 250px; overflow-y: auto;"></div>
                </div>

                <!-- Step 2: Upload Foto + Keterangan -->
                <div id="add-step-2" class="d-none">
                    <div class="alert alert-info d-flex align-items-center mb-3">
                        <i class="bi bi-person me-2"></i>
                        <span>Penemu: <strong id="step2PenemuName">-</strong></span>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-auto" id="btnBackStep1">
                            <i class="bi bi-arrow-left me-1"></i> Ganti NIK
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select id="addCategory" class="form-select">
                                <option value="">— Pilih —</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->Id_Category); ?>"><?php echo e($c->Name_Category); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="addDate" class="form-control" value="<?php echo e(date('Y-m-d')); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Foto Temuan <span class="text-danger">*</span></label>
                        <input type="file" id="addFotoTemuan" class="form-control" accept="image/*" capture="environment">
                    </div>
                    <div class="mb-3" id="previewAddFotoSection" style="display:none;">
                        <label class="form-label text-muted small">Pratinjau Foto</label><br>
                        <img id="previewAddFoto" src="" alt="Preview" class="img-fluid rounded" style="max-height:250px; cursor:pointer;" title="Klik untuk edit foto">
                        <br>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="btnEditAddFoto">
                            <i class="bi bi-pencil me-1"></i> Edit Foto
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Temuan <span class="text-danger">*</span></label>
                        <textarea id="addDescTemuan" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="d-flex justify-content-end border-top pt-3 mt-3">
                        <button type="button" class="btn btn-primary" id="btnSaveTemuan">
                            <i class="bi bi-save me-1"></i> Simpan Temuan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Temuan Modal -->
<div class="modal fade" id="viewTemuanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" style="width: 100vw;max-width: none;height: 100%;margin-left: 10px;margin-right: 10px;">
        <div class="modal-content">
            <div class="modal-header px-5 d-flex justify-content-between align-items-center">
                <h5 class="modal-title">Detail Temuan <span id="modalTemuanNo"></span></h5>
                <div>
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" id="prevTemuan">&laquo; Prev</button>
                    <button type="button" class="btn btn-outline-primary btn-sm me-5" id="nextTemuan">Next &raquo;</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-0">
                            <label class="form-label">Penemu :</label>
                            <span id="modalNamaPenemu" class="fw-bold text-primary"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2">
                            <label class="form-label">PIC :</label>
                            <span id="modalPicProsesName" class="fw-bold text-info">-</span>
                        </div>
                        <div class="mb-0 d-flex align-items-center">
                            <label class="form-label me-3 mb-0">Status :</label>
                            <div class="form-check form-switch mb-0 ms-2">
                                <input class="form-check-input" type="checkbox" id="statusSwitchInput" value="closed">
                                <label class="form-check-label" for="statusSwitchInput">Closed</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Foto Temuan</label><br>
                            <img id="modalFotoTemuan" src="" alt="Foto Temuan" class="img-fluid rounded border" style="max-height:500px;">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Foto Perbaikan</label><br>
                            <img id="modalFotoUpdate" src="" alt="Foto Perbaikan" class="img-fluid rounded border" style="max-height:500px;">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-1">
                            <label class="form-label">Temuan :</label>
                            <p id="modalDescTemuan" class="border p-2 rounded bg-light"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-1">
                            <label class="form-label">Perbaikan :</label>
                            <p id="modalDescUpdate" class="border p-2 rounded bg-light"></p>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="mb-3">
                    <h5 class="fw-bold">Update Perbaikan</h5>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Cari PIC Proses <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="text" id="pic_proses_search" class="form-control" placeholder="Ketik nama PIC untuk mencari..." autocomplete="off">
                        <div id="picProsesResults" class="list-group position-absolute w-100" style="z-index:1050; max-height:200px; overflow-y:auto; display:none;"></div>
                    </div>
                    <div id="selectedPicProses" class="mt-2 d-none">
                        <span class="badge bg-primary fs-6 p-2" id="selectedPicProsesText"></span>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-1" id="clearPicProses"><i class="bi bi-x"></i></button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Foto Perbaikan</label>
                    <input type="file" id="Path_Update_Temuan" class="form-control" accept="image/*" capture="environment">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi Perbaikan</label>
                    <textarea id="Desc_Update_Temuan" rows="3" class="form-control"></textarea>
                </div>
                <button type="button" class="btn btn-primary" id="btnUpdatePerbaikan">Update Perbaikan</button>
            </div>
        </div>
    </div>
</div>

<!-- TUI Image Editor Modal -->
<div class="modal fade" id="tuiEditorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Foto Temuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 d-flex flex-column" style="min-height:0;">
                <div id="custom-tui-toolbar" class="p-2 border-bottom d-flex flex-wrap justify-content-start align-items-center gap-2 bg-light">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary" data-tool="draw"><i class="bi bi-pencil"></i></button>
                        <button type="button" class="btn btn-outline-primary" data-tool="rect"><i class="bi bi-square"></i></button>
                        <button type="button" class="btn btn-outline-primary" data-tool="arrow"><i class="bi bi-arrow-right"></i></button>
                    </div>
                    <div class="vr mx-3 d-none d-md-block"></div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-tool="undo"><i class="bi bi-arrow-counterclockwise"></i></button>
                        <button type="button" class="btn btn-outline-secondary" data-tool="redo"><i class="bi bi-arrow-clockwise"></i></button>
                        <button type="button" class="btn btn-outline-danger" data-tool="delete"><i class="bi bi-trash"></i></button>
                    </div>
                    <div class="ms-auto d-flex gap-2">
                        <button type="button" class="btn btn-success" id="tui-save-btn">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
                <div id="tui-editor-container" class="d-flex justify-content-center align-items-center bg-dark-subtle" style="flex:1; overflow:hidden;">
                    <div id="tui-image-editor" style="width:100%; height:100%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<script src="<?php echo e(asset('assets/vendor/fabric/fabric.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/tui-color-picker/tui-color-picker.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/tui-image-editor/tui-image-editor.js')); ?>"></script>

<script>
    (function() {
        let temuanButtons = Array.from(document.querySelectorAll(".view-temuan"));
        let currentIndex = -1;
        let currentTemuanId = null;

        let tuiEditor = null;
        let editedImageData = null;
        let selectedNikPenemu = '';
        let selectedNamaPenemu = '';
        let selectedPicProsesNik = '';

        function resizeImage(file, maxWidth = 1280, maxHeight = 1280, quality = 0.8) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                const reader = new FileReader();
                reader.onload = e => {
                    img.onload = () => {
                        let ratio = Math.min(maxWidth / img.width, maxHeight / img.height, 1);
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.round(img.width * ratio);
                        canvas.height = Math.round(img.height * ratio);
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        resolve(canvas.toDataURL('image/jpeg', quality));
                    };
                    img.onerror = reject;
                    img.src = e.target.result;
                };
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }

        // TUI Editor
        function openTuiEditor(imageUrl) {
            const modal = new bootstrap.Modal(document.getElementById('tuiEditorModal'));
            modal.show();

            modal._element.addEventListener('shown.bs.modal', () => {
                const container = document.getElementById('tui-image-editor');
                container.innerHTML = '';
                tuiEditor = new tui.ImageEditor(container, {
                    usageStatistics: false,
                    cssMaxWidth: window.innerWidth,
                    cssMaxHeight: window.innerHeight - 120,
                });

                tuiEditor.loadImageFromURL(imageUrl, 'uploaded').then(() => {
                    const canvas = tuiEditor._graphics.getCanvas();
                    canvas.selectionColor = 'rgba(233,30,99,0.15)';
                    canvas.selectionBorderColor = '#e91e63';
                    fabric.Object.prototype.set({
                        borderColor: '#e91e63', cornerColor: '#e91e63',
                        cornerStrokeColor: '#e91e63', transparentCorners: false,
                        padding: 10
                    });
                });
            }, { once: true });

            modal._element.addEventListener('hidden.bs.modal', () => {
                if (tuiEditor) { tuiEditor.destroy(); tuiEditor = null; }
            }, { once: true });
        }

        $(document).on('click', '[data-tool]', function() {
            if (!tuiEditor) return;
            const action = $(this).data('tool');
            tuiEditor.stopDrawingMode();
            const canvas = tuiEditor._graphics.getCanvas();

            if (action === 'draw') {
                tuiEditor.startDrawingMode('FREE_DRAWING');
                tuiEditor.setBrush({ width: 10, color: '#e91e63' });
            } else if (action === 'rect') {
                const rect = new fabric.Rect({
                    left: canvas.getWidth() / 2, top: canvas.getHeight() / 2,
                    width: 200, height: 150, fill: 'transparent',
                    stroke: '#e91e63', strokeWidth: 5, originX: 'center', originY: 'center'
                });
                canvas.add(rect); canvas.setActiveObject(rect);
            } else if (action === 'arrow') {
                const arrow = new fabric.Group([
                    new fabric.Rect({ left: -20, top: -2, width: 40, height: 4, fill: '#e91e63', originX: 'center', originY: 'center' }),
                    new fabric.Triangle({ left: 20, width: 15, height: 15, fill: '#e91e63', originX: 'center', originY: 'center', angle: 90 })
                ], { left: canvas.getWidth() / 2, top: canvas.getHeight() / 2, originX: 'center', originY: 'center' });
                canvas.add(arrow); canvas.setActiveObject(arrow); canvas.renderAll();
            } else if (action === 'undo') tuiEditor.undo();
            else if (action === 'redo') tuiEditor.redo();
            else if (action === 'delete') {
                const active = canvas.getActiveObject();
                if (active) { canvas.remove(active); canvas.renderAll(); }
            }
        });

        $(document).on('click', '#tui-save-btn', function() {
            const dataURL = tuiEditor.toDataURL({ format: 'jpeg', quality: 0.85 });
            bootstrap.Modal.getInstance(document.getElementById('tuiEditorModal')).hide();
            $('#previewAddFoto').attr('src', dataURL);
            editedImageData = dataURL;
        });

        // Add Temuan
        function goToStep(step) {
            $('#add-step-1').toggleClass('d-none', step !== 1);
            $('#add-step-2').toggleClass('d-none', step !== 2);
            $('#step-ind-1').toggleClass('active', step >= 1);
            $('#step-ind-2').toggleClass('active', step >= 2);
        }
        $('#btnBackStep1').click(() => goToStep(1));

        let nikSearchTimeout;
        $('#inputNikPenemu').on('input', function() {
            clearTimeout(nikSearchTimeout);
            const q = $(this).val().trim();
            if (q.length < 1) { $('#nikSearchResults').empty(); return; }
            nikSearchTimeout = setTimeout(() => {
                fetch(`<?php echo e(route("leaders.temuans.search-employee")); ?>?q=${encodeURIComponent(q)}`)
                    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                    .then(data => {
                        const res = data.results || [];
                        const $container = $('#nikSearchResults').empty();
                        if (res.length === 0) $container.html('<div class="list-group-item text-muted">Tidak ditemukan</div>');
                        res.forEach(emp => {
                            $container.append($('<a>', {
                                href: '#', class: 'list-group-item list-group-item-action',
                                html: `<strong>${emp.nama}</strong> <span class="text-muted">(${emp.nik})</span>`,
                                click: (e) => {
                                    e.preventDefault();
                                    selectedNikPenemu = emp.nik;
                                    selectedNamaPenemu = emp.nama;
                                    $('#step2PenemuName').text(`${emp.text}`);
                                    goToStep(2);
                                }
                            }));
                        });
                    })
                    .catch(err => console.error('Search employee error:', err));
            }, 300);
        });

        $('#addFotoTemuan').on('change', async function(e) {
            const file = e.target.files[0];
            if (file) {
                const dataUrl = await resizeImage(file);
                $('#previewAddFoto').attr('src', dataUrl);
                $('#previewAddFotoSection').show();
                editedImageData = dataUrl;
            }
        });

        $('#btnEditAddFoto, #previewAddFoto').click(function() {
            const src = $('#previewAddFoto').attr('src');
            if (src) openTuiEditor(src);
        });

        $('#addTemuanModal').on('hidden.bs.modal', function() {
            goToStep(1);
            selectedNikPenemu = '';
            selectedNamaPenemu = '';
            editedImageData = null;
            $('#inputNikPenemu, #addCategory, #addFotoTemuan, #addDescTemuan').val('');
            $('#addDate').val('<?php echo e(date('Y-m-d')); ?>');
            $('#nikSearchResults').empty();
            $('#previewAddFotoSection').hide();
        });

        $('#btnSaveTemuan').click(async function() {
            const desc = $('#addDescTemuan').val().trim();
            const cat = $('#addCategory').val();
            const date = $('#addDate').val();

            if (!cat || !date || !desc || !editedImageData) {
                alert('Mohon isi semua data (Kategori, Tanggal, Foto, Deskripsi).');
                return;
            }

            const formData = new FormData();
            formData.append('_token', '<?php echo e(csrf_token()); ?>');
            formData.append('Id_Category', cat);
            formData.append('Date_Temuan', date);
            formData.append('Desc_Temuan', desc);
            formData.append('NIK_Penemu', selectedNikPenemu ? `${selectedNikPenemu} - ${selectedNamaPenemu}` : '');
            formData.append('Photo_Temuan_1_data', editedImageData);

            const btn = $(this);
            btn.prop('disabled', true).text('Menyimpan...');

            fetch('<?php echo e(route("leaders.temuans.store")); ?>', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(res => {
                    if(res.success) location.reload();
                    else alert('Gagal menyimpan temuan: ' + res.message);
                }).finally(() => btn.prop('disabled', false).text('Simpan Temuan'));
        });

        // View Temuan
        function loadTemuanData(btn) {
            currentTemuanId = btn.dataset.id;
            $('#modalTemuanNo').text('#' + btn.dataset.iteration).addClass('badge bg-secondary ms-2 fs-5');
            $('#modalNamaPenemu').text(btn.dataset.namaPenemu);
            $('#modalPicProsesName').text(btn.dataset.picProsesNik || '-');
            $('#modalDescTemuan').text(btn.dataset.descTemuan || '-');
            $('#modalDescUpdate').text(btn.dataset.descUpdate || '-');

            $('#modalFotoTemuan').attr('src', btn.dataset.fotoTemuan ? `<?php echo e(asset('uploads')); ?>/${btn.dataset.fotoTemuan}` : '<?php echo e(asset('storage/no-img.jpeg')); ?>');
            $('#modalFotoUpdate').attr('src', btn.dataset.fotoUpdate ? `<?php echo e(asset('uploads')); ?>/${btn.dataset.fotoUpdate}` : '<?php echo e(asset('storage/no-img.jpeg')); ?>');

            $('#statusSwitchInput').prop('checked', btn.dataset.status === 'closed');

            selectedPicProsesNik = btn.dataset.picProsesNik || '';
            $('#selectedPicProses').addClass('d-none');
            $('#pic_proses_search').val('');
            $('#Desc_Update_Temuan').val(btn.dataset.descUpdate || '');
            $('#Path_Update_Temuan').val('');
        }

        $('#viewTemuanModal').on('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            if (btn) {
                currentIndex = temuanButtons.indexOf(btn);
                loadTemuanData(btn);
            }
        });

        $('#nextTemuan').click(() => {
            if (currentIndex < temuanButtons.length - 1) loadTemuanData(temuanButtons[++currentIndex]);
        });
        $('#prevTemuan').click(() => {
            if (currentIndex > 0) loadTemuanData(temuanButtons[--currentIndex]);
        });

        // Status Update
        $('#statusSwitchInput').change(function() {
            const status = this.checked ? 'closed' : 'open';
            fetch(`<?php echo e(url('leader/temuans')); ?>/${currentTemuanId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
                body: JSON.stringify({ Status: status })
            }).then(r => r.json()).then(res => {
                if(res.success) {
                    const btn = temuanButtons[currentIndex];
                    btn.dataset.status = status;
                    const row = btn.closest('tr');
                    status === 'closed' ? row.classList.add('done-row') : row.classList.remove('done-row');
                }
            });
        });

        // Search PIC
        let picSearchTimeout2;
        $('#pic_proses_search').on('input', function() {
            clearTimeout(picSearchTimeout2);
            const q = $(this).val().trim();
            if (q.length < 1) { $('#picProsesResults').hide(); return; }
            picSearchTimeout2 = setTimeout(() => {
                fetch(`<?php echo e(route("leaders.temuans.search-pic")); ?>?q=${encodeURIComponent(q)}&type=member`)
                    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
                    .then(data => {
                        const res = data.results || [];
                        const $container = $('#picProsesResults').empty().show();
                        if (res.length === 0) $container.html('<div class="list-group-item text-muted">Tidak ditemukan</div>');
                        res.forEach(emp => {
                            $container.append($('<a>', {
                                href: '#', class: 'list-group-item list-group-item-action',
                                html: `<strong>${emp.text}</strong>`,
                                click: (e) => {
                                    e.preventDefault();
                                    selectedPicProsesNik = emp.text; 
                                    $('#pic_proses_search').val('');
                                    $('#selectedPicProsesText').text(emp.text);
                                    $('#selectedPicProses').removeClass('d-none');
                                    $container.hide();
                                }
                            }));
                        });
                    })
                    .catch(err => console.error('Search PIC error:', err));
            }, 300);
        });

        $('#clearPicProses').click(() => {
            selectedPicProsesNik = '';
            $('#selectedPicProses').addClass('d-none');
        });

        // Update Perbaikan
        $('#btnUpdatePerbaikan').click(async function() {
            if (!selectedPicProsesNik) {
                alert('Pilih PIC Proses terlebih dahulu!');
                return;
            }
            const desc = $('#Desc_Update_Temuan').val().trim();
            const file = document.getElementById('Path_Update_Temuan').files[0];

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('_token', '<?php echo e(csrf_token()); ?>');
            formData.append('NIK_PIC_Proses', selectedPicProsesNik);
            formData.append('Desc_Improvement', desc);
            formData.append('Date_Improvement', new Date().toISOString().split('T')[0]);

            if (file) {
                const dataUrl = await resizeImage(file);
                formData.append('Photo_Improvement_1_data', dataUrl);
            }

            const btn = $(this);
            btn.prop('disabled', true).text('Menyimpan...');

            fetch(`<?php echo e(url('leader/temuans')); ?>/${currentTemuanId}`, { method: 'POST', body: formData })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        location.reload();
                    } else {
                        alert('Gagal update.');
                    }
                }).finally(() => btn.prop('disabled', false).text('Update Perbaikan'));
        });

        window.deleteTemuan = function(id) {
            if(!confirm('Yakin ingin menghapus temuan ini?')) return;
            fetch(`<?php echo e(url('leader/temuans')); ?>/${id}`, {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
            }).then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            }).then(res => {
                if(res.success) location.reload();
                else alert('Gagal: ' + (res.message || 'unknown'));
            }).catch(err => {
                alert('Error: ' + err.message);
            });
        };

        // Filters
        function applyFilters() {
            const cat = $('#filterCategory').val();
            const status = $('#filterStatus').val();
            $('#example tbody tr').each(function() {
                const tr = $(this);
                const cCat = tr.data('category');
                const cStat = tr.data('status');
                let show = true;
                if (cat && cCat != cat) show = false;
                if (status && cStat != status) show = false;
                tr.toggle(show);
            });
        }
        $('#filterCategory, #filterStatus').change(applyFilters);
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('leaders.layouts.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/leaders/temuans/index.blade.php ENDPATH**/ ?>