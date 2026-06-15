@extends("template.index")

@section("title")
    Calculator Pecahan Rupiah
@endsection

@push("css")
    <style>
        .calculator-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
        }

        .calculator-card {
            background: var(--bs-card-bg);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            transition: all 0.3s ease;
        }

        [data-bs-theme='dark'] .calculator-card {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .calculator-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .calculator-subtitle {
            color: var(--bs-body-color);
            opacity: 0.7;
            margin-bottom: 30px;
        }

        .total-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .total-display::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(
                circle,
                rgba(255, 255, 255, 0.1) 0%,
                transparent 70%
            );
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .total-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .total-amount {
            font-size: 3rem;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .total-amount.zero {
            font-size: 2rem;
            opacity: 0.7;
        }

        .calculator-modes {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .mode-btn {
            flex: 1;
            min-width: 150px;
            padding: 15px;
            font-size: 1rem;
            font-weight: 600;
            border: 3px solid #e0e0e0;
            background: transparent;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--bs-body-color);
        }

        [data-bs-theme='dark'] .mode-btn {
            border-color: rgba(255, 255, 255, 0.2);
        }

        .mode-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .mode-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
        }

        .quick-add-section {
            background: var(--bs-body-bg);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #e0e0e0;
        }

        [data-bs-theme='dark'] .quick-add-section {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .quick-add-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 20px;
        }

        .quick-add-form {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--bs-body-color);
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            font-weight: 600;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: var(--bs-card-bg);
            color: var(--bs-body-color);
        }

        [data-bs-theme='dark'] .form-input {
            border-color: rgba(255, 255, 255, 0.2);
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-select {
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            font-weight: 600;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: var(--bs-card-bg);
            color: var(--bs-body-color);
            cursor: pointer;
        }

        [data-bs-theme='dark'] .form-select {
            border-color: rgba(255, 255, 255, 0.2);
        }

        .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .add-btn {
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .denominations-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .denominations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }

        .denomination-btn {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border: none;
            border-radius: 15px;
            padding: 20px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme='dark'] .denomination-btn {
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .denomination-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .denomination-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        [data-bs-theme='dark'] .denomination-btn:hover {
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .denomination-btn:active {
            transform: scale(0.95);
        }

        .denomination-btn-value {
            font-size: 1.4rem;
            font-weight: 800;
            color: #667eea;
            margin-bottom: 5px;
        }

        .denomination-btn-label {
            font-size: 0.85rem;
            color: var(--bs-body-color);
            opacity: 0.7;
        }

        .denomination-btn-count {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            opacity: 0;
            transform: scale(0);
            transition: all 0.3s ease;
        }

        .denomination-btn.has-count .denomination-btn-count {
            opacity: 1;
            transform: scale(1);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .action-btn {
            flex: 1;
            min-width: 150px;
            padding: 18px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .clear-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
        }

        .clear-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
        }

        .undo-btn {
            background: linear-gradient(135deg, #feca57 0%, #ff9f43 100%);
            color: white;
        }

        .undo-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(254, 202, 87, 0.4);
        }

        .history-section {
            margin-top: 30px;
            padding: 25px;
            background: var(--bs-body-bg);
            border-radius: 15px;
            border: 2px solid #e0e0e0;
        }

        [data-bs-theme='dark'] .history-section {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .history-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 15px;
        }

        .history-list {
            max-height: 250px;
            overflow-y: auto;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background: var(--bs-card-bg);
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 0.95rem;
            color: var(--bs-body-color);
        }

        .history-item:last-child {
            margin-bottom: 0;
        }

        .history-item-value {
            font-weight: 700;
            color: #667eea;
        }

        .history-item-time {
            font-size: 0.8rem;
            opacity: 0.6;
        }

        .history-empty {
            text-align: center;
            padding: 20px;
            color: var(--bs-body-color);
            opacity: 0.5;
        }

        .summary-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .summary-card {
            background: var(--bs-body-bg);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            border: 2px solid #e0e0e0;
        }

        [data-bs-theme='dark'] .summary-card {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .summary-card-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: #667eea;
            margin-bottom: 5px;
        }

        .summary-card-label {
            font-size: 0.9rem;
            color: var(--bs-body-color);
            opacity: 0.7;
        }

        .calculation-result {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-top: 15px;
            font-weight: 600;
            text-align: center;
            display: none;
        }

        .calculation-result.show {
            display: block;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .calculator-card {
                padding: 25px;
            }

            .calculator-title {
                font-size: 1.5rem;
            }

            .total-amount {
                font-size: 2rem;
            }

            .denominations-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 12px;
            }

            .denomination-btn {
                padding: 15px 10px;
            }

            .denomination-btn-value {
                font-size: 1.2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
            }

            .quick-add-form {
                flex-direction: column;
            }

            .form-group {
                width: 100%;
            }
        }
    </style>
@endpush

@section("main")
    <div class="page-content">
        <div class="container-fluid">
            <div class="calculator-container">
                <div class="calculator-card">
                    <h1 class="calculator-title">
                        🧮 Calculator Pecahan Rupiah
                    </h1>
                    <p class="calculator-subtitle">
                        Klik pecahan atau gunakan form perhitungan
                    </p>

                    <div class="total-display">
                        <div class="total-label">Total Uang</div>
                        <div class="total-amount zero" id="totalAmount">
                            Rp 0
                        </div>
                    </div>

                    <div class="calculator-modes">
                        <button
                            class="mode-btn active"
                            onclick="setMode('click')"
                            id="modeClick"
                        >
                            🖱️ Mode Klik
                        </button>
                        <button
                            class="mode-btn"
                            onclick="setMode('input')"
                            id="modeInput"
                        >
                            ✏️ Mode Input
                        </button>
                    </div>

                    <div
                        class="quick-add-section"
                        id="quickAddSection"
                        style="display: none"
                    >
                        <h3 class="quick-add-title">📝 Input Pecahan</h3>

                        <div class="form-group" style="margin-bottom: 15px">
                            <label class="form-label">Pilih Pecahan</label>
                            <select
                                class="form-select"
                                id="denominationSelect"
                                onchange="updateCalculation()"
                            >
                                <option value="">-- Pilih Pecahan --</option>
                            </select>
                        </div>

                        <div class="quick-add-form">
                            <div class="form-group">
                                <label class="form-label">
                                    Jumlah Lembar/Koin (x)
                                </label>
                                <input
                                    type="number"
                                    class="form-input"
                                    id="piecesInput"
                                    min="1"
                                    placeholder="Masukkan jumlah"
                                    oninput="calculateFromPieces()"
                                />
                            </div>
                            <div class="form-group">
                                <label class="form-label">
                                    Total Hasil (y)
                                </label>
                                <input
                                    type="number"
                                    class="form-input"
                                    id="totalInput"
                                    min="100"
                                    placeholder="Masukkan total"
                                    oninput="calculateFromTotal()"
                                />
                            </div>
                            <button class="add-btn" onclick="addFromInput()">
                                ➕ Tambahkan
                            </button>
                        </div>

                        <div class="calculation-result" id="calculationResult">
                            <!-- Calculation result will appear here -->
                        </div>
                    </div>

                    <div class="denominations-section">
                        <h3 class="section-title">💵 Pecahan Uang Kertas</h3>
                        <div class="denominations-grid" id="paperDenominations">
                            <!-- Paper denominations will be generated here -->
                        </div>
                    </div>

                    <div class="denominations-section">
                        <h3 class="section-title">🪙 Pecahan Uang Logam</h3>
                        <div class="denominations-grid" id="coinDenominations">
                            <!-- Coin denominations will be generated here -->
                        </div>
                    </div>

                    <div
                        class="summary-section"
                        id="summarySection"
                        style="display: none"
                    >
                        <div class="summary-card">
                            <div class="summary-card-value" id="totalPieces">
                                0
                            </div>
                            <div class="summary-card-label">
                                Total Lembar/Koin
                            </div>
                        </div>
                        <div class="summary-card">
                            <div
                                class="summary-card-value"
                                id="usedDenominations"
                            >
                                0
                            </div>
                            <div class="summary-card-label">Jenis Pecahan</div>
                        </div>
                        <div class="summary-card">
                            <div
                                class="summary-card-value"
                                id="largestDenomination"
                            >
                                Rp 0
                            </div>
                            <div class="summary-card-label">
                                Pecahan Terbesar
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button
                            class="action-btn undo-btn"
                            onclick="undoLast()"
                        >
                            ↩️ Undo Terakhir
                        </button>
                        <button
                            class="action-btn clear-btn"
                            onclick="clearCalculator()"
                        >
                            🗑️ Bersihkan Semua
                        </button>
                    </div>

                    <div
                        class="history-section"
                        id="historySection"
                        style="display: none"
                    >
                        <h3 class="history-title">📜 Riwayat</h3>
                        <div class="history-list" id="historyList">
                            <!-- History items will be generated here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const paperDenominations = [
            { value: 100000, label: '100 Ribu' },
            { value: 50000, label: '50 Ribu' },
            { value: 20000, label: '20 Ribu' },
            { value: 10000, label: '10 Ribu' },
            { value: 5000, label: '5 Ribu' },
            { value: 2000, label: '2 Ribu' },
            { value: 1000, label: '1 Ribu' },
        ];

        const coinDenominations = [
            { value: 500, label: '500 Perak' },
            { value: 200, label: '200 Perak' },
            { value: 100, label: '100 Perak' },
        ];

        const allDenominations = [...paperDenominations, ...coinDenominations];

        let totalAmount = 0;
        let denominationCounts = {};
        let history = [];
        let currentMode = 'click';

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function initializeDenominations() {
            // Initialize all denominations with 0 count
            allDenominations.forEach((denom) => {
                denominationCounts[denom.value] = 0;
            });

            // Populate denomination select dropdown
            const select = document.getElementById('denominationSelect');
            allDenominations.forEach((denom) => {
                const option = document.createElement('option');
                option.value = denom.value;
                option.textContent = `Rp ${formatNumber(denom.value)} - ${denom.label}`;
                select.appendChild(option);
            });

            // Create paper denomination buttons
            const paperGrid = document.getElementById('paperDenominations');
            paperDenominations.forEach((denom) => {
                const btn = createDenominationButton(denom);
                paperGrid.appendChild(btn);
            });

            // Create coin denomination buttons
            const coinGrid = document.getElementById('coinDenominations');
            coinDenominations.forEach((denom) => {
                const btn = createDenominationButton(denom);
                coinGrid.appendChild(btn);
            });
        }

        function createDenominationButton(denom) {
            const btn = document.createElement('button');
            btn.className = 'denomination-btn';
            btn.dataset.value = denom.value;
            btn.innerHTML = `
            <span class="denomination-btn-count">0</span>
            <div class="denomination-btn-value">Rp ${formatNumber(denom.value)}</div>
            <div class="denomination-btn-label">${denom.label}</div>
        `;
            btn.onclick = () => addDenomination(denom.value);
            return btn;
        }

        function setMode(mode) {
            currentMode = mode;

            // Update mode buttons
            document
                .getElementById('modeClick')
                .classList.toggle('active', mode === 'click');
            document
                .getElementById('modeInput')
                .classList.toggle('active', mode === 'input');

            // Show/hide quick add section
            document.getElementById('quickAddSection').style.display =
                mode === 'input' ? 'block' : 'none';
        }

        function updateCalculation() {
            const denomValue = parseInt(
                document.getElementById('denominationSelect').value,
            );
            const piecesInput = document.getElementById('piecesInput');
            const totalInput = document.getElementById('totalInput');
            const resultDiv = document.getElementById('calculationResult');

            if (!denomValue) {
                piecesInput.disabled = true;
                totalInput.disabled = true;
                resultDiv.classList.remove('show');
                return;
            }

            piecesInput.disabled = false;
            totalInput.disabled = false;

            // Calculate based on which input has value
            if (piecesInput.value) {
                const pieces = parseInt(piecesInput.value);
                const total = pieces * denomValue;
                totalInput.value = total;
                resultDiv.innerHTML = `Rp ${formatNumber(denomValue)} × ${pieces} = Rp ${formatNumber(total)}`;
                resultDiv.classList.add('show');
            } else if (totalInput.value) {
                const total = parseInt(totalInput.value);
                const pieces = Math.floor(total / denomValue);
                piecesInput.value = pieces;
                const calculatedTotal = pieces * denomValue;
                resultDiv.innerHTML = `Rp ${formatNumber(total)} ÷ Rp ${formatNumber(denomValue)} = ${pieces} lembar/koin (Rp ${formatNumber(calculatedTotal)})`;
                resultDiv.classList.add('show');
            } else {
                resultDiv.classList.remove('show');
            }
        }

        function calculateFromPieces() {
            const denomValue = parseInt(
                document.getElementById('denominationSelect').value,
            );
            if (!denomValue) return;

            const pieces = parseInt(
                document.getElementById('piecesInput').value,
            );
            if (!pieces) {
                document.getElementById('totalInput').value = '';
                document
                    .getElementById('calculationResult')
                    .classList.remove('show');
                return;
            }

            const total = pieces * denomValue;
            document.getElementById('totalInput').value = total;

            const resultDiv = document.getElementById('calculationResult');
            resultDiv.innerHTML = `Rp ${formatNumber(denomValue)} × ${pieces} = Rp ${formatNumber(total)}`;
            resultDiv.classList.add('show');
        }

        function calculateFromTotal() {
            const denomValue = parseInt(
                document.getElementById('denominationSelect').value,
            );
            if (!denomValue) return;

            const total = parseInt(document.getElementById('totalInput').value);
            if (!total) {
                document.getElementById('piecesInput').value = '';
                document
                    .getElementById('calculationResult')
                    .classList.remove('show');
                return;
            }

            const pieces = Math.floor(total / denomValue);
            document.getElementById('piecesInput').value = pieces;

            const calculatedTotal = pieces * denomValue;
            const resultDiv = document.getElementById('calculationResult');
            resultDiv.innerHTML = `Rp ${formatNumber(total)} ÷ Rp ${formatNumber(denomValue)} = ${pieces} lembar/koin (Rp ${formatNumber(calculatedTotal)})`;
            resultDiv.classList.add('show');
        }

        function addFromInput() {
            const denomValue = parseInt(
                document.getElementById('denominationSelect').value,
            );
            const pieces = parseInt(
                document.getElementById('piecesInput').value,
            );

            if (!denomValue) {
                alert('Silakan pilih pecahan terlebih dahulu');
                return;
            }

            if (!pieces || pieces < 1) {
                alert('Silakan masukkan jumlah lembar/koin yang valid');
                return;
            }

            // Add the denomination pieces
            for (let i = 0; i < pieces; i++) {
                addDenomination(denomValue, false);
            }

            // Clear inputs
            document.getElementById('piecesInput').value = '';
            document.getElementById('totalInput').value = '';
            document
                .getElementById('calculationResult')
                .classList.remove('show');
        }

        function addDenomination(value, addToHistory = true) {
            totalAmount += value;
            denominationCounts[value]++;

            // Update button count display
            const btn = document.querySelector(`[data-value="${value}"]`);
            if (btn) {
                btn.querySelector('.denomination-btn-count').textContent =
                    denominationCounts[value];
                btn.classList.add('has-count');
            }

            // Update total display
            updateTotalDisplay();

            // Add to history
            if (addToHistory) {
                addToHistory(value);
            }

            // Update summary
            updateSummary();

            // Show history section
            if (addToHistory) {
                document.getElementById('historySection').style.display =
                    'block';
            }
        }

        function updateTotalDisplay() {
            const totalDisplay = document.getElementById('totalAmount');
            totalDisplay.textContent = 'Rp ' + formatNumber(totalAmount);

            if (totalAmount > 0) {
                totalDisplay.classList.remove('zero');
            } else {
                totalDisplay.classList.add('zero');
            }
        }

        function addToHistory(value) {
            const now = new Date();
            const time = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            });

            history.unshift({
                value: value,
                time: time,
                runningTotal: totalAmount,
            });

            updateHistoryDisplay();
        }

        function updateHistoryDisplay() {
            const historyList = document.getElementById('historyList');
            historyList.innerHTML = '';

            history.forEach((item, index) => {
                const historyItem = document.createElement('div');
                historyItem.className = 'history-item';
                historyItem.innerHTML = `
                <div>
                    <span class="history-item-value">+ Rp ${formatNumber(item.value)}</span>
                    <span style="opacity: 0.6; margin-left: 10px;">Total: Rp ${formatNumber(item.runningTotal)}</span>
                </div>
                <div class="history-item-time">${item.time}</div>
            `;
                historyList.appendChild(historyItem);
            });
        }

        function updateSummary() {
            const summarySection = document.getElementById('summarySection');
            summarySection.style.display = 'grid';

            let totalPieces = 0;
            let usedDenominations = 0;
            let largestDenomination = 0;

            Object.keys(denominationCounts).forEach((value) => {
                const count = denominationCounts[value];
                if (count > 0) {
                    totalPieces += count;
                    usedDenominations++;
                    if (parseInt(value) > largestDenomination) {
                        largestDenomination = parseInt(value);
                    }
                }
            });

            document.getElementById('totalPieces').textContent = totalPieces;
            document.getElementById('usedDenominations').textContent =
                usedDenominations;
            document.getElementById('largestDenomination').textContent =
                'Rp ' + formatNumber(largestDenomination);
        }

        function undoLast() {
            if (history.length === 0) {
                return;
            }

            const lastItem = history[0];
            totalAmount -= lastItem.value;
            denominationCounts[lastItem.value]--;

            // Update button count display
            const btn = document.querySelector(
                `[data-value="${lastItem.value}"]`,
            );
            if (btn) {
                btn.querySelector('.denomination-btn-count').textContent =
                    denominationCounts[lastItem.value];
                if (denominationCounts[lastItem.value] === 0) {
                    btn.classList.remove('has-count');
                }
            }

            // Remove from history
            history.shift();
            updateHistoryDisplay();

            // Update total display
            updateTotalDisplay();

            // Update summary
            if (history.length === 0) {
                document.getElementById('summarySection').style.display =
                    'none';
                document.getElementById('historySection').style.display =
                    'none';
            } else {
                updateSummary();
            }
        }

        function clearCalculator() {
            if (history.length === 0) {
                return;
            }

            if (
                !confirm('Apakah Anda yakin ingin menghapus semua perhitungan?')
            ) {
                return;
            }

            totalAmount = 0;
            denominationCounts = {};
            history = [];

            // Reset all denomination counts
            allDenominations.forEach((denom) => {
                denominationCounts[denom.value] = 0;
            });

            // Reset button displays
            document.querySelectorAll('.denomination-btn').forEach((btn) => {
                btn.querySelector('.denomination-btn-count').textContent = '0';
                btn.classList.remove('has-count');
            });

            // Reset displays
            updateTotalDisplay();
            document.getElementById('summarySection').style.display = 'none';
            document.getElementById('historySection').style.display = 'none';
            document.getElementById('historyList').innerHTML = '';

            // Reset input form
            document.getElementById('denominationSelect').value = '';
            document.getElementById('piecesInput').value = '';
            document.getElementById('totalInput').value = '';
            document
                .getElementById('calculationResult')
                .classList.remove('show');
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', initializeDenominations);
    </script>
@endsection
