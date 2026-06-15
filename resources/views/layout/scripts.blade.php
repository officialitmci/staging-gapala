<!-- JAVASCRIPT -->
<script src="{{ asset("assets/libs/bootstrap/js/bootstrap.bundle.min.js") }}"></script>
<script src="{{ asset("assets/libs/simplebar/simplebar.min.js") }}"></script>
<script src="{{ asset("assets/libs/node-waves/waves.min.js") }}"></script>
<script src="{{ asset("assets/libs/feather-icons/feather.min.js") }}"></script>
<script src="{{ asset("assets/js/pages/plugins/lord-icon-2.1.0.js") }}"></script>
<script src="{{ asset("assets/js/plugins.js") }}"></script>

<!-- apexcharts -->
<script src="{{ asset("assets/libs/apexcharts/apexcharts.min.js") }}"></script>

<!-- Vector map-->
<script src="{{ asset("assets/libs/jsvectormap/js/jsvectormap.min.js") }}"></script>
<script src="{{ asset("assets/libs/jsvectormap/maps/world-merc.js") }}"></script>
<!--Swiper slider js-->
<script src="{{ asset("assets/libs/swiper/swiper-bundle.min.js") }}"></script>

<!-- Dashboard init -->
<script src="{{ asset("assets/js/pages/dashboard-ecommerce.init.js") }}"></script>

<!-- App js -->
<script src="{{ asset("assets/js/app.js") }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnSearch = document.getElementById('btn-search');
        const inputKeyword = document.getElementById('phone-keyword');
        const resultBox = document.getElementById('chat-result');
        const messageBubble = document.querySelector('.message-bubble');
        const messageOffcanvas = document.getElementById('message-offcanvas');

        btnSearch.addEventListener('click', searchPhone);

        inputKeyword.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchPhone();
            }
        });

        function setLoading(state) {
            btnSearch.disabled = state;
            document
                .getElementById('btn-text')
                ?.classList.toggle('d-none', state);
            document
                .getElementById('btn-loading')
                ?.classList.toggle('d-none', !state);
        }

        function searchPhone() {
            const keyword = inputKeyword.value.trim();
            if (!keyword || btnSearch.disabled) return;

            setLoading(true);

            resultBox.innerHTML = `
            <div class="text-center text-muted medium mb-2">
                🔍 Mencari "<b>${keyword}</b>"...
            </div>
        `;

            fetch('{{ route("scraping.phone") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ keyword }),
            })
                .then((res) => res.json())
                .then((data) => {
                    if (!data.success) {
                        resultBox.innerHTML = `<div class="alert alert-warning">${data.message}</div>`;
                        return;
                    }

                    resultBox.innerHTML = `
                <div class="mb-2 text-center">
                    <strong class="d-block mb-2">${data.name}</strong>
                </div>

                <div class="alert alert-secondary py-2 mb-2" role="alert">
                    <strong>Grade A</strong>
                    <span class="float-end fw-bold">Rp ${data.grades.A}</span>
                </div>

                <div class="alert alert-success py-2 mb-2" role="alert">
                    <strong>Grade B</strong>
                    <span class="float-end fw-bold">Rp ${data.grades.B}</span>
                </div>

                <div class="alert alert-warning py-2 mb-2" role="alert">
                    <strong>Grade C</strong>
                    <span class="float-end fw-bold">Rp ${data.grades.C}</span>
                </div>

                <div class="alert alert-danger py-2 mb-0" role="alert">
                    <strong>Grade D</strong>
                    <span class="float-end fw-bold">Rp ${data.grades.D}</span>
                </div>
            `;

                    messageBubble.classList.remove('d-none');
                    messageOffcanvas.classList.remove('d-none');
                })
                .catch(() => {
                    resultBox.innerHTML = `<div class="alert alert-danger">Gagal mengambil data</div>`;
                })
                .finally(() => {
                    setLoading(false);
                });
        }
    });
</script>

@stack("script")
