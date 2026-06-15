@extends("template.index")

@section("title")
    Gapala | Pengaturan Surat Bukti Gadai
@endsection

@push("css")
    <link href="{{ asset("assets/libs/quill/quill.snow.css") }}" rel="stylesheet" type="text/css" />
    <style>
        .policy-editor {
            min-height: 180px;
        }

        .policy-editor .ql-editor {
            min-height: 180px;
        }

        .policy-preview {
            line-height: 1.55;
        }

        .policy-preview p:last-child {
            margin-bottom: 0;
        }

        .policy-preview ol,
        .policy-preview ul {
            counter-reset: list-0 list-1 list-2 list-3 list-4 list-5 list-6 list-7 list-8 list-9;
            margin-bottom: 0;
            padding-left: 1.5em;
        }

        .policy-preview ol > li,
        .policy-preview ul > li {
            list-style-type: none;
        }

        .policy-preview li::before {
            display: inline-block;
            margin-left: -1.5em;
            margin-right: 0.3em;
            text-align: right;
            white-space: nowrap;
            width: 1.2em;
        }

        .policy-preview ul > li::before,
        .policy-preview li[data-list="bullet"]::before {
            content: "\2022";
        }

        .policy-preview ol > li,
        .policy-preview li[data-list="ordered"] {
            counter-increment: list-0;
            counter-reset: list-1 list-2 list-3 list-4 list-5 list-6 list-7 list-8 list-9;
        }

        .policy-preview ol > li::before,
        .policy-preview li[data-list="ordered"]::before {
            content: counter(list-0, decimal) ". ";
        }

        .policy-preview ol > li[data-list="bullet"],
        .policy-preview ul > li[data-list="bullet"] {
            counter-increment: none;
        }

        .policy-preview ol > li.ql-indent-1,
        .policy-preview li[data-list="ordered"].ql-indent-1 {
            counter-increment: list-1;
            counter-reset: list-2 list-3 list-4 list-5 list-6 list-7 list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-1::before,
        .policy-preview li[data-list="ordered"].ql-indent-1::before {
            content: counter(list-1, lower-alpha) ". ";
        }

        .policy-preview ol > li.ql-indent-2,
        .policy-preview li[data-list="ordered"].ql-indent-2 {
            counter-increment: list-2;
            counter-reset: list-3 list-4 list-5 list-6 list-7 list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-2::before,
        .policy-preview li[data-list="ordered"].ql-indent-2::before {
            content: counter(list-2, lower-roman) ". ";
        }

        .policy-preview ol > li.ql-indent-3,
        .policy-preview li[data-list="ordered"].ql-indent-3 {
            counter-increment: list-3;
            counter-reset: list-4 list-5 list-6 list-7 list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-3::before,
        .policy-preview li[data-list="ordered"].ql-indent-3::before {
            content: counter(list-3, decimal) ". ";
        }

        .policy-preview ol > li.ql-indent-4,
        .policy-preview li[data-list="ordered"].ql-indent-4 {
            counter-increment: list-4;
            counter-reset: list-5 list-6 list-7 list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-4::before,
        .policy-preview li[data-list="ordered"].ql-indent-4::before {
            content: counter(list-4, lower-alpha) ". ";
        }

        .policy-preview ol > li.ql-indent-5,
        .policy-preview li[data-list="ordered"].ql-indent-5 {
            counter-increment: list-5;
            counter-reset: list-6 list-7 list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-5::before,
        .policy-preview li[data-list="ordered"].ql-indent-5::before {
            content: counter(list-5, lower-roman) ". ";
        }

        .policy-preview ol > li.ql-indent-6,
        .policy-preview li[data-list="ordered"].ql-indent-6 {
            counter-increment: list-6;
            counter-reset: list-7 list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-6::before,
        .policy-preview li[data-list="ordered"].ql-indent-6::before {
            content: counter(list-6, decimal) ". ";
        }

        .policy-preview ol > li.ql-indent-7,
        .policy-preview li[data-list="ordered"].ql-indent-7 {
            counter-increment: list-7;
            counter-reset: list-8 list-9;
        }

        .policy-preview ol > li.ql-indent-7::before,
        .policy-preview li[data-list="ordered"].ql-indent-7::before {
            content: counter(list-7, lower-alpha) ". ";
        }

        .policy-preview ol > li.ql-indent-8,
        .policy-preview li[data-list="ordered"].ql-indent-8 {
            counter-increment: list-8;
            counter-reset: list-9;
        }

        .policy-preview ol > li.ql-indent-8::before,
        .policy-preview li[data-list="ordered"].ql-indent-8::before {
            content: counter(list-8, lower-roman) ". ";
        }

        .policy-preview ol > li[data-list="bullet"],
        .policy-preview ul > li[data-list="bullet"] {
            counter-increment: none;
        }

        .policy-preview ol > li[data-list="bullet"]::before,
        .policy-preview ul > li[data-list="bullet"]::before {
            content: "\2022";
        }

        .policy-preview .ql-indent-1 {
            padding-left: 3em;
        }

        .policy-preview li.ql-indent-1 {
            padding-left: 4.5em;
        }

        .policy-preview .ql-indent-2 {
            padding-left: 6em;
        }

        .policy-preview li.ql-indent-2 {
            padding-left: 7.5em;
        }

        .policy-preview .ql-indent-3 {
            padding-left: 9em;
        }

        .policy-preview li.ql-indent-3 {
            padding-left: 10.5em;
        }

        .policy-preview .ql-indent-4 {
            padding-left: 12em;
        }

        .policy-preview li.ql-indent-4 {
            padding-left: 13.5em;
        }

        .policy-preview .ql-indent-5 {
            padding-left: 15em;
        }

        .policy-preview li.ql-indent-5 {
            padding-left: 16.5em;
        }

        .policy-preview .ql-indent-6 {
            padding-left: 18em;
        }

        .policy-preview li.ql-indent-6 {
            padding-left: 19.5em;
        }

        .policy-preview .ql-indent-7 {
            padding-left: 21em;
        }

        .policy-preview li.ql-indent-7 {
            padding-left: 22.5em;
        }

        .policy-preview .ql-indent-8 {
            padding-left: 24em;
        }

        .policy-preview li.ql-indent-8 {
            padding-left: 25.5em;
        }

        .policy-preview .ql-align-center {
            text-align: center;
        }

        .policy-preview .ql-align-right {
            text-align: right;
        }

        .policy-preview .ql-align-justify {
            text-align: justify;
        }
    </style>
@endpush

@section("main")
    @php
        $policyMeta = [
            "perhatian" => "Perhatian",
            "perjanjian" => "Perjanjian Utang Piutang Dengan Jaminan Gadai",
            "pengaduan" => "Mekanisme Pengaduan",
        ];
    @endphp

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div
                        class="page-title-box d-sm-flex align-items-center justify-content-between"
                    >
                        <h4 class="mb-sm-0">Pengaturan Surat Bukti Gadai</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript:void(0);">Pengaturan</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Surat Bukti Gadai
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @if (session("success"))
                <div class="alert alert-success">{{ session("success") }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Preview PDF Surat Bukti Gadai</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <a
                            href="{{ route("pengaturan-surat-bukti-gadai.preview") }}"
                            target="_blank"
                            class="btn btn-outline-secondary"
                        >
                            Buka Preview di Tab Baru
                        </a>
                    </div>

                    <iframe
                        id="previewFrame"
                        src="{{ route("pengaturan-surat-bukti-gadai.preview") }}#toolbar=0"
                        style="width: 100%; min-height: 720px; border: 1px solid #dee2e6; border-radius: 6px;"
                    ></iframe>
                    <small class="text-muted d-block mt-2">
                        Preview ini menggunakan data template (dummy) dan point policy terbaru.
                    </small>
                </div>
            </div>

            @foreach ($policyMeta as $policyName => $policyTitle)
                @php
                    $policy = $policies->get($policyName);
                    $points = $policy?->points?->sortBy("id") ?? collect();
                @endphp

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ $policyTitle }}</h5>
                    </div>
                    <div class="card-body">
                        <form
                            method="POST"
                            action="{{ route("pengaturan-surat-bukti-gadai.store") }}"
                            class="mb-4 form-policy-editor"
                        >
                            @csrf
                            <input type="hidden" name="policy_name" value="{{ $policyName }}" />
                            <input
                                type="hidden"
                                name="text"
                                class="input-policy-text"
                                value="{{ old("policy_name") === $policyName ? old("text") : "" }}"
                            />
                            <div class="row g-2">
                                <div class="col-md-10">
                                    <div class="border rounded">
                                        <div
                                            class="policy-editor js-quill-editor"
                                            data-placeholder="Masukkan point untuk {{ strtolower($policyTitle) }}"
                                        ></div>
                                    </div>
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        Tambah Point
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 64px;">No</th>
                                        <th>Point</th>
                                        <th style="width: 160px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($points as $index => $point)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="policy-preview">{!! $point->text !!}</div>
                                            </td>
                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-warning btn-edit-point"
                                                    data-point-id="{{ $point->id }}"
                                                >
                                                    Edit
                                                </button>
                                                <textarea
                                                    class="d-none point-text-source"
                                                    id="point-text-{{ $point->id }}"
                                                >{{ $point->text }}</textarea>
                                                <form
                                                    method="POST"
                                                    action="{{ route("pengaturan-surat-bukti-gadai.points.destroy", $point->id) }}"
                                                    class="d-inline form-delete-point"
                                                >
                                                    @csrf
                                                    @method("DELETE")
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                Belum ada point.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="modal fade" id="editPointModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditPoint" method="POST" class="form-policy-editor">
                    @csrf
                    @method("PUT")
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Point Policy</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="text" id="editPointText" class="input-policy-text" />
                        <div class="border rounded">
                            <div
                                id="editPointEditor"
                                class="policy-editor js-quill-editor"
                                data-placeholder="Ubah point policy"
                            ></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push("script")
    <script src="{{ asset("assets/libs/sweetalert2/sweetalert2.min.js") }}"></script>
    <script src="{{ asset("assets/libs/quill/quill.min.js") }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const editModalEl = document.getElementById("editPointModal");
            const editModal = new bootstrap.Modal(editModalEl);
            const editForm = document.getElementById("formEditPoint");
            const quillOptions = {
                theme: "snow",
                placeholder: "",
                modules: {
                    toolbar: [
                        [{ header: [false, 2, 3] }],
                        ["bold", "italic", "underline", "strike"],
                        [{ list: "ordered" }, { list: "bullet" }],
                        [{ indent: "-1" }, { indent: "+1" }],
                        [{ align: [] }],
                        ["clean"],
                    ],
                },
            };

            const formEditors = new Map();

            document.querySelectorAll(".form-policy-editor").forEach((form) => {
                const editorElement = form.querySelector(".js-quill-editor");
                const inputElement = form.querySelector(".input-policy-text");

                if (!editorElement || !inputElement) {
                    return;
                }

                const editor = new Quill(editorElement, {
                    ...quillOptions,
                    placeholder: editorElement.dataset.placeholder || "",
                });

                if (inputElement.value) {
                    editor.clipboard.dangerouslyPasteHTML(inputElement.value);
                }

                formEditors.set(form, { editor, inputElement });

                form.addEventListener("submit", function (event) {
                    const html = editor.root.innerHTML.trim();
                    const plainText = editor.getText().replace(/\s+/g, " ").trim();

                    inputElement.value = html;

                    if (!plainText) {
                        event.preventDefault();

                        Swal.fire({
                            title: "Point belum diisi",
                            text: "Isi point policy terlebih dahulu.",
                            icon: "warning",
                            confirmButtonText: "Tutup",
                        });
                    }
                });
            });

            document.querySelectorAll(".btn-edit-point").forEach((button) => {
                button.addEventListener("click", function () {
                    const pointId = this.dataset.pointId;
                    const pointText =
                        document.getElementById("point-text-" + pointId)?.value || "";
                    const editorData = formEditors.get(editForm);

                    editForm.action = "{{ url("/pengaturan-policy-surat-bukti-gadai/points") }}/" + pointId;

                    if (editorData) {
                        editorData.editor.setContents([]);
                        editorData.editor.clipboard.dangerouslyPasteHTML(pointText);
                        editorData.inputElement.value = pointText;
                    }

                    editModal.show();
                });
            });

            document.querySelectorAll(".form-delete-point").forEach((form) => {
                form.addEventListener("submit", function (event) {
                    event.preventDefault();

                    Swal.fire({
                        title: "Hapus point?",
                        text: "Data point yang dihapus tidak bisa dikembalikan.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Ya, hapus",
                        cancelButtonText: "Batal",
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
