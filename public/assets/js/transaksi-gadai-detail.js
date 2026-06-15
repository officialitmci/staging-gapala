(function () {
    const btn = document.getElementById('btnPrintInterestBreakdown');
    if (!btn) return;

    btn.addEventListener('click', function () {
        const collapseEl = document.getElementById('interestBreakdownCollapse');
        if (collapseEl && !collapseEl.classList.contains('show') && window.bootstrap?.Collapse) {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).show();
        }

        setTimeout(function () {
            const container = document.getElementById('print-interest-breakdown');
            const content = container ? container.innerHTML : '';
            const printWindow = window.open('', '_blank');
            if (!printWindow || !content) {
                window.print();
                return;
            }

            const css = `
                @page { size: A5 portrait; margin: 6mm 6mm 10mm 6mm; }
                html, body { margin: 0; padding: 0; }
                body { background: #ffffff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .interest-print-wrapper { font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif; color: #111827; }
                .interest-print-header { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding-bottom: 6px; border-bottom: 2px solid #111827; margin-bottom: 8px; }
                .interest-print-logo { height: 42px; width: auto; }
                .interest-print-title { margin: 0; font-size: 14px; font-weight: 700; letter-spacing: 0.2px; }
                .interest-print-subtitle { margin: 2px 0 0 0; font-size: 10px; color: #4b5563; }
                .interest-print-meta { width: 100%; border: 1px solid #e5e7eb; border-radius: 8px; padding: 6px 8px; margin-bottom: 8px; }
                .interest-print-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 12px; font-size: 10px; }
                .interest-print-meta-item { display: flex; gap: 8px; }
                .interest-print-meta-label { min-width: 90px; color: #6b7280; }
                .interest-print-table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
                .interest-print-table th, .interest-print-table td { border: 1px solid #d1d5db; padding: 4px 5px; vertical-align: top; }
                .interest-print-table thead th { background: #f3f4f6; font-weight: 700; text-transform: uppercase; font-size: 8.5px; letter-spacing: 0.04em; color: #111827; }
                .interest-print-table tr, .interest-print-table td, .interest-print-table th { page-break-inside: avoid; }
                tr.table-success td { background: #d1e7dd !important; }
                .interest-print-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 9px; color: #6b7280; padding-top: 6px; border-top: 1px solid #e5e7eb; position: fixed; left: 6mm; right: 6mm; bottom: 4mm; background: #ffffff; }
                .interest-print-wrapper { padding-bottom: 12mm; }
            `;

            printWindow.document.open();
            printWindow.document.write(`
                <!doctype html>
                <html>
                    <head>
                        <meta charset="utf-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1" />
                        <title>Breakdown Bunga</title>
                        <style>${css}</style>
                    </head>
                    <body>${content}</body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();

            const doPrint = () => {
                try {
                    printWindow.print();
                } finally {
                    printWindow.onafterprint = function () {
                        printWindow.close();
                    };
                }
            };

            if (printWindow.document.readyState === 'complete') {
                setTimeout(doPrint, 150);
            } else {
                printWindow.addEventListener('load', function () {
                    setTimeout(doPrint, 150);
                });
            }
        }, 150);
    });
})();

(function () {
    const thumbnails = Array.from(document.querySelectorAll('.thumbnail'));
    const mainImage = document.getElementById('mainImage');
    const modalImage = document.getElementById('modalImage');
    const modalEl = document.getElementById('imageModal');

    if (!mainImage || thumbnails.length === 0) return;

    const getActive = () => thumbnails.find((t) => t.classList.contains('active')) || thumbnails[0];
    mainImage.src = getActive().getAttribute('src') || '';

    thumbnails.forEach((thumb) => {
        thumb.addEventListener('click', function () {
            const src = this.getAttribute('src') || '';
            mainImage.src = src;
            thumbnails.forEach((t) => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    mainImage.addEventListener('click', function () {
        if (!modalImage || !modalEl) return;
        modalImage.src = mainImage.src;
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    });
})();

(function () {
    const proofButtons = Array.from(document.querySelectorAll('.loan-payment-proof-button'));
    const modalImage = document.getElementById('modalImage');
    const modalEl = document.getElementById('imageModal');

    if (!modalImage || !modalEl || proofButtons.length === 0) return;

    proofButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const imageSrc = this.getAttribute('data-proof-image') || '';
            if (!imageSrc) return;

            modalImage.src = imageSrc;
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });
    });
})();

(function () {
    const submitPaymentBtn = document.getElementById('submitPayment');
    const paymentModal = document.getElementById('paymentModal');
    const paymentStatusBanner = paymentModal?.querySelector('.payment-status-banner');
    const paymentTypeRadios = document.querySelectorAll('input[name="payment_type"]');
    const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    const partialPaymentAmountContainer = document.getElementById('partialPaymentAmountContainer');
    const paymentAmountInput = document.getElementById('paymentAmount');
    const topUpAdminAmountContainer = document.getElementById('topUpAdminAmountContainer');
    const topUpAdminAmountInput = document.getElementById('topUpAdminAmount');
    const paymentNotesInput = document.getElementById('paymentNotes');
    const transferBookContainer = document.getElementById('transferBookContainer');
    const transferBookInput = document.getElementById('transferBook');
    const minAmountText = document.getElementById('minAmountText');
    const summaryPrincipalRow = document.getElementById('summaryPrincipalRow');
    const summaryPrincipalLabel = document.getElementById('summaryPrincipalLabel');
    const summaryPrincipal = document.getElementById('summaryPrincipal');
    const summaryInterestLabel = document.getElementById('summaryInterestLabel');
    const summaryInterest = document.getElementById('summaryInterest');
    const summaryAdminRow = document.getElementById('summaryAdminRow');
    const summaryAdminLabel = document.getElementById('summaryAdminLabel');
    const summaryAdmin = document.getElementById('summaryAdmin');
    const summaryFineLabel = document.getElementById('summaryFineLabel');
    const summaryFine = document.getElementById('summaryFine');
    const summaryTotal = document.getElementById('summaryTotal');
    const summaryTotalLabel = document.getElementById('summaryTotalLabel');
    const topUpChargeDisplay = document.getElementById('topUpChargeDisplay');
    const topUpNetDisplay = document.getElementById('topUpNetDisplay');
    const topUpInsufficientWarning = document.getElementById('topUpInsufficientWarning');
    const partialPaymentTypeContainer = document.getElementById('partialPaymentTypeContainer');

    if (!submitPaymentBtn || !paymentModal || !paymentStatusBanner) return;

    const customerId = submitPaymentBtn.getAttribute('data-customer-id') || '';
    const paymentUrl = submitPaymentBtn.getAttribute('data-payment-url') || '';
    const isLate = paymentStatusBanner.dataset.isLate === '1';
    const isGoldCollateral = paymentModal.dataset.isGold === '1';
    const isGoldPriceUpdated = paymentModal.dataset.goldPriceUpdated === '1';
    const totals = {
        principal: Number(paymentStatusBanner.dataset.totalPinjaman || 0),
        interest: Number(paymentStatusBanner.dataset.totalBunga || 0),
        fullNormal: Number(paymentStatusBanner.dataset.fullNormal || 0),
        fullLate: Number(paymentStatusBanner.dataset.fullLate || 0),
        partialNormal: Number(paymentStatusBanner.dataset.partialNormal || 0),
        partialLate: Number(paymentStatusBanner.dataset.partialLate || 0),
        fineFull: Number(paymentStatusBanner.dataset.dendaFull || 0),
        finePartial: Number(paymentStatusBanner.dataset.dendaPartial || 0),
        goldShortfall: Number(paymentStatusBanner.dataset.goldShortfall || 0),
        topUpBase: Number(paymentStatusBanner.dataset.topupBase || 0),
        topUpChargeNormal: Number(paymentStatusBanner.dataset.topupChargeNormal || 0),
        topUpChargeLate: Number(paymentStatusBanner.dataset.topupChargeLate || 0),
    };

    function formatToRupiah(amount) {
        return `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;
    }

    function getSelectedType() {
        return document.querySelector('input[name="payment_type"]:checked')?.value || 'full';
    }

    function getMinimumPartial() {
        return isLate ? totals.partialLate : totals.partialNormal;
    }

    function parseCurrency(formattedValue) {
        if (!formattedValue) return 0;
        return parseInt(formattedValue.replace(/\D/g, ''), 10) || 0;
    }

    function getTopUpAdminAmount() {
        return parseCurrency(topUpAdminAmountInput?.value || '0');
    }

    function getTopUpChargeAmount() {
        return totals.interest + (isLate ? totals.finePartial : 0) + getTopUpAdminAmount();
    }

    function getAvailableTopUpAmount() {
        return Math.max(0, totals.topUpBase);
    }

    function isTopUpChargeGreaterThanIncrease() {
        return totals.topUpBase < getTopUpChargeAmount();
    }

    function hasGoldPriceValidationError() {
        return isGoldCollateral && !isGoldPriceUpdated;
    }

    function showGoldPriceWarning() {
        window.Swal?.fire?.({
            icon: 'warning',
            title: 'Harga emas belum terupdate',
            text: 'Pelunasan, perpanjangan, atau top up pinjaman belum dapat diproses sampai harga emas diperbarui.',
            confirmButtonColor: '#3085d6'
        });
    }

    function togglePaymentFormState(disabled) {
        paymentTypeRadios.forEach((radio) => {
            radio.disabled = disabled;
        });

        paymentMethodRadios.forEach((radio) => {
            radio.disabled = disabled;
        });

        if (paymentAmountInput) {
            paymentAmountInput.disabled = disabled;
        }

        if (topUpAdminAmountInput) {
            topUpAdminAmountInput.disabled = disabled;
        }

        if (paymentNotesInput) {
            paymentNotesInput.disabled = disabled;
        }

        if (transferBookInput) {
            transferBookInput.disabled = disabled;
        }

        submitPaymentBtn.disabled = disabled;
    }

    function getSelectedMethod() {
        return document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';
    }

    function updateTransferBookVisibility() {
        const isTransfer = getSelectedMethod() === 'transfer';
        if (transferBookContainer) {
            transferBookContainer.style.display = isTransfer ? 'block' : 'none';
        }
        if (transferBookInput) {
            transferBookInput.required = isTransfer;
            if (!isTransfer) {
                transferBookInput.value = '';
            }
        }
    }

    function updatePaymentSummary() {
        const paymentType = getSelectedType();
        const isPartialType = paymentType === 'partial';
        const isTopUpType = paymentType === 'topup';
        let principalAmount = totals.principal;
        let interestAmount = totals.interest;
        let adminAmount = 0;
        let fineAmount = 0;
        let totalAmount = isLate ? totals.fullLate : totals.fullNormal;

        if (isPartialType) {
            totalAmount = getMinimumPartial();
            principalAmount = isGoldCollateral ? totals.goldShortfall : Math.round(totals.principal * 0.1);
            fineAmount = isLate ? totals.finePartial : 0;
        } else if (isTopUpType) {
            principalAmount = totals.topUpBase;
            interestAmount = totals.interest;
            adminAmount = getTopUpAdminAmount();
            fineAmount = isLate ? totals.finePartial : 0;
            totalAmount = getTopUpChargeAmount();
        } else {
            fineAmount = isLate ? totals.fineFull : 0;
        }

        if (summaryPrincipalLabel) {
            summaryPrincipalLabel.textContent = isTopUpType
                ? 'Tambahan Pinjaman'
                : isPartialType && isGoldCollateral && totals.goldShortfall > 0
                    ? 'Selisih Emas Turun'
                    : isPartialType
                        ? 'Pokok Dibayar'
                        : 'Pokok Pinjaman';
        }
        if (summaryPrincipalRow) {
            summaryPrincipalRow.style.display = isPartialType && isGoldCollateral && totals.goldShortfall <= 0 ? 'none' : '';
        }
        if (summaryInterestLabel) summaryInterestLabel.textContent = 'Bunga';
        if (summaryAdminLabel) summaryAdminLabel.textContent = 'Admin Top Up';
        if (summaryAdminRow) summaryAdminRow.style.display = isTopUpType ? 'flex' : 'none';
        if (summaryFineLabel) summaryFineLabel.textContent = isTopUpType ? 'Denda Perpanjangan' : 'Denda';
        if (summaryPrincipal) summaryPrincipal.textContent = formatToRupiah(principalAmount);
        if (summaryInterest) summaryInterest.textContent = formatToRupiah(interestAmount);
        if (summaryAdmin) summaryAdmin.textContent = formatToRupiah(adminAmount);
        if (summaryFine) summaryFine.textContent = formatToRupiah(fineAmount);
        if (summaryTotal) summaryTotal.textContent = formatToRupiah(totalAmount);
        if (summaryTotalLabel) {
            summaryTotalLabel.textContent = isPartialType ? 'Minimal Bayar' : isTopUpType ? 'Total Wajib Dibayar' : 'Total Bayar';
        }
        if (topUpChargeDisplay) {
            topUpChargeDisplay.textContent = formatToRupiah(getTopUpChargeAmount());
        }
        if (topUpNetDisplay) {
            topUpNetDisplay.textContent = formatToRupiah(getAvailableTopUpAmount());
        }
        if (topUpInsufficientWarning) {
            topUpInsufficientWarning.style.display = isTopUpChargeGreaterThanIncrease() ? 'block' : 'none';
        }
    }

    paymentTypeRadios.forEach((radio) => {
        radio.addEventListener('change', function () {
            const isPartial = this.value === 'partial';
            const isTopUp = this.value === 'topup';

            const shouldShowPartialPaymentType =
                (isPartial || isTopUp) && isGoldCollateral;

            if (partialPaymentTypeContainer) {
                partialPaymentTypeContainer.style.display = shouldShowPartialPaymentType ? 'block' : 'none';
            }

            if (partialPaymentAmountContainer && paymentAmountInput) {
                if (isPartial) {
                    partialPaymentAmountContainer.style.display = 'block';

                    const minPartial = getMinimumPartial();
                    paymentAmountInput.value = minPartial.toLocaleString('id-ID');

                    if (minAmountText) {
                        minAmountText.textContent = formatToRupiah(minPartial);
                    }
                } else {
                    partialPaymentAmountContainer.style.display = 'none';
                    paymentAmountInput.value = '';
                }
            }

            if (topUpAdminAmountContainer) {
                topUpAdminAmountContainer.style.display = this.value === 'topup' ? 'block' : 'none';
            }

            updatePaymentSummary();
        });
    });

    paymentMethodRadios.forEach((radio) => {
        radio.addEventListener('change', updateTransferBookVisibility);
    });

    if (paymentAmountInput) {
        paymentAmountInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value === '') {
                e.target.value = '';
                return;
            }
            value = parseInt(value, 10);
            e.target.value = value.toLocaleString('id-ID');
        });
    }

    if (topUpAdminAmountInput) {
        topUpAdminAmountInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value === '') {
                e.target.value = '';
                updatePaymentSummary();
                return;
            }
            value = parseInt(value, 10);
            e.target.value = value.toLocaleString('id-ID');
            updatePaymentSummary();
        });
    }

    updatePaymentSummary();
    updateTransferBookVisibility();

   const initialType = getSelectedType();
    const isInitialPartial = initialType === 'partial';
    const isInitialTopUp = initialType === 'topup';

    const shouldShowInitialPartialPaymentType =
        (isInitialPartial || isInitialTopUp) && isGoldCollateral;

    if (partialPaymentTypeContainer) {
        partialPaymentTypeContainer.style.display =
            shouldShowInitialPartialPaymentType ? 'block' : 'none';
    }

    if (partialPaymentAmountContainer) {
        partialPaymentAmountContainer.style.display =
            isInitialPartial ? 'block' : 'none';
    }

    paymentModal.addEventListener('show.bs.modal', function () {
        const shouldDisablePayment = hasGoldPriceValidationError();
        togglePaymentFormState(shouldDisablePayment);

        if (shouldDisablePayment) {
            showGoldPriceWarning();
        }
    });

    submitPaymentBtn.addEventListener('click', function () {
        if (hasGoldPriceValidationError()) {
            showGoldPriceWarning();
            return;
        }

        const paymentType = document.querySelector('input[name="payment_type"]:checked')?.value;
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
        const cicilEmasType = document.querySelector('input[name="cicil_emas"]:checked')?.value || 'tidak_perpanjang';
        const notes = paymentNotesInput?.value || '';
        const paymentAmount = paymentAmountInput?.value || '';
        const topUpAdminAmount = getTopUpAdminAmount();
        const transferBook = transferBookInput?.files?.[0] || null;

        if (!paymentType) {
            window.Swal?.fire?.({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Silakan pilih jenis pembayaran.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        if (!paymentMethod) {
            window.Swal?.fire?.({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Silakan pilih metode pembayaran.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        if (paymentMethod === 'transfer') {
            if (!transferBook) {
                window.Swal?.fire?.({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan upload bukti transfer.',
                    confirmButtonColor: '#3085d6'
                });
                transferBookInput?.focus();
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(transferBook.type)) {
                window.Swal?.fire?.({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Bukti transfer harus berupa gambar JPG, PNG, atau WebP.',
                    confirmButtonColor: '#3085d6'
                });
                transferBookInput?.focus();
                return;
            }

            if (transferBook.size > 2 * 1024 * 1024) {
                window.Swal?.fire?.({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Ukuran bukti transfer maksimal 2 MB.',
                    confirmButtonColor: '#3085d6'
                });
                transferBookInput?.focus();
                return;
            }
        }

        if (paymentType === 'partial' && !paymentAmount) {
            window.Swal?.fire?.({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Silakan masukkan jumlah pembayaran.',
                confirmButtonColor: '#3085d6'
            });
            paymentAmountInput?.focus();
            return;
        }

        if (paymentType === 'partial') {
            const minPartial = getMinimumPartial();
            const typedAmount = parseCurrency(paymentAmount);
            if (typedAmount < minPartial) {
                window.Swal?.fire?.({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: `Jumlah minimal pembayaran sebagian adalah ${formatToRupiah(minPartial)}.`,
                    confirmButtonColor: '#3085d6'
                });
                paymentAmountInput?.focus();
                return;
            }
        }

        if (paymentType === 'topup') {
            if (totals.topUpBase <= 0) {
                window.Swal?.fire?.({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Top up pinjaman tidak tersedia untuk kondisi harga emas saat ini.',
                    confirmButtonColor: '#3085d6'
                });
                return;
            }

            if (isTopUpChargeGreaterThanIncrease()) {
                window.Swal?.fire?.({
                    icon: 'warning',
                    title: 'Top up belum dapat diproses',
                    text: 'Total kenaikan emas lebih kecil dari bunga, biaya admin top up, dan denda yang wajib dibayar terlebih dahulu.',
                    confirmButtonColor: '#3085d6'
                });
                return;
            }
        }

        if (!paymentUrl) {
            window.Swal?.fire?.({
                icon: 'error',
                title: 'Error',
                text: 'URL pembayaran tidak tersedia.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        submitPaymentBtn.disabled = true;
        submitPaymentBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';

        const formData = new FormData();
        formData.append('payment_type', paymentType);
        formData.append('payment_method', paymentMethod);
        formData.append('notes', notes);
        if (customerId) formData.append('customer_id', customerId);
        if (paymentMethod === 'transfer' && transferBook) {
            formData.append('transfer_book', transferBook);
        }

        if (paymentType === 'partial') {
            formData.append('amount', String(parseCurrency(paymentAmount)));
            formData.append('cicil_emas_type', cicilEmasType);
        }

        if (paymentType === 'topup') {
            formData.append('topup_admin_amount', String(topUpAdminAmount));
            formData.append('cicil_emas_type', cicilEmasType);
        }

        fetch(paymentUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json',
            },
            body: formData,
        })
            .then((response) => response.json())
            .then((data) => {
                if (data?.success) {
                    window.Swal?.fire?.({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        confirmButtonColor: '#3085d6'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    window.Swal?.fire?.({
                        icon: 'error',
                        title: 'Gagal',
                        text: data?.message || 'Terjadi kesalahan saat memproses pembayaran.',
                        confirmButtonColor: '#3085d6'
                    });
                }
            })
            .catch(() => {
                window.Swal?.fire?.({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.',
                    confirmButtonColor: '#3085d6'
                });
            })
            .finally(() => {
                submitPaymentBtn.disabled = false;
                submitPaymentBtn.innerHTML = '<i class="ri-check-line me-1"></i> Proses Pembayaran';
            });
    });
})();
