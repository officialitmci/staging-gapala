<div>
    <div class="mb-3">
        <label for="nik" class="form-label">NIK (16 Digit)</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="ri-user-search-line"></i>
            </span>
            <input
                type="text"
                id="nik"
                name="nik"
                wire:model.live="nik"
                class="form-control"
                placeholder="Masukkan 16 digit NIK"
                maxlength="16"
            />
            @if ($isLoading)
                <span class="input-group-text">
                    <span
                        class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"
                    ></span>
                </span>
            @endif
        </div>

        @if ($errors->has("nik"))
            <div class="mt-2 alert alert-danger" role="alert">
                {{ $errors->first("nik") }}
            </div>
        @endif
    </div>

    @if ($customer)
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="ri-error-warning-line fs-4 me-2"></i>
            <div>
                <strong>Data Nasabah Sudah Ada!</strong>
                <br />
                <small>
                    <a
                        class="text-danger"
                        href="/customer/{{ $customer->id }}"
                        target="_blank"
                    >
                        {{ $customer->name }}
                    </a>
                    - {{ $customer->phone }}
                </small>
            </div>
        </div>
    @endif
</div>
