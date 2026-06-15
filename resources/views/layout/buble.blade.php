<div class="message-bubble d-md-block">
    <button
        class="btn btn-success rounded-circle shadow-lg btn-icon btn-lg"
        data-bs-toggle="offcanvas"
        data-bs-target="#message-offcanvas"
        aria-controls="message-offcanvas"
        type="button"
    >
        <div class="mt-2">
            <i class="mdi mdi-robot-outline fs-24"></i>
            <p class="fs-14" style="margin-top: -10px">HPS</p>
        </div>
    </button>
</div>

<!-- Offcanvas Message -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="message-offcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">HPS Handphone</h5>
        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
        ></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        <!-- RESULT -->
        <div id="chat-result" class="flex-grow-1 mb-3 overflow-auto">
            <div class="text-muted text-center text-md">
                Masukkan nama handphone untuk cek harga
            </div>
        </div>

        <!-- INPUT -->
        <div class="border-top pt-2">
            <div class="input-group">
                <input
                    type="text"
                    id="phone-keyword"
                    class="form-control"
                    placeholder="Contoh: iPhone 13 Pro"
                />
                <button class="btn btn-success" id="btn-search">
                    <span id="btn-text">Cari</span>
                    <span
                        id="btn-loading"
                        class="spinner-border spinner-border-sm d-none"
                    ></span>
                </button>
            </div>
        </div>
    </div>
</div>
