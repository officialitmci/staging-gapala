<div
    id="bukaCabang"
    class="modal fade"
    tabindex="-1"
    aria-hidden="true"
    style="display: none"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 overflow-hidden">
            <div class="modal-header p-3">
                <h4 class="card-title mb-0">💵 Data Kas Penutupan Terakhir</h4>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="bg-primary rounded-5 p-5">
                            <h2 class="text-white text-center">
                                @if ($lastClosingLog)
                                    Rp
                                    {{ number_format($lastClosingLog->closing_balance, 0, ",", ".") }}
                                @else
                                        Rp 0
                                @endif
                            </h2>
                        </div>
                    </div>
                    <div class="col-xxl-12 my-5">
                        <div class="">
                            <h5 class="text-muted">
                                KETERANGAN PECAHAN MATA UANG
                            </h5>
                            <table class="mt-3">
                                @if ($lastClosingLog && $lastClosingLog->bankNotes->count())
                                    @foreach ($lastClosingLog->bankNotes as $bankNote)
                                        <tr>
                                            <td>
                                                Pecahan Rp
                                                {{ number_format($bankNote->denomination, 0, ",", ".") }}
                                            </td>
                                            <td>
                                                x
                                                {{ $bankNote->pivot->amount }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="2" class="text-muted">
                                            Belum ada data penutupan sebelumnya
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <form action="{{ route("branch.open") }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="ri-door-open-line me-1"></i>
                            Buka Cabang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
