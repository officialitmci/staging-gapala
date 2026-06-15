<html lang="id"><head>
        <meta charset="UTF-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="ie=edge" http-equiv="X-UA-Compatible">
        <title>Bukti Pelunasan</title>

        <link rel="preload" as="style" href="{{ asset('css/sbg.css') }}"><link rel="modulepreload" as="script" href="{{ asset('js/sbg.js') }}"><link rel="stylesheet" href="{{ asset('css/sbg.css') }}" data-navigate-track="reload"><script type="module" src="{{ asset('js/sbg.js') }}" data-navigate-track="reload"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <script>
            window.addEventListener('load', () => window.setTimeout(() => {
                const makeLink = (asset) => {
                    const link = document.createElement('link')

                    Object.keys(asset).forEach((attribute) => {
                        link.setAttribute(attribute, asset[attribute])
                    })

                    return link
                }

                const loadNext = (assets, count) => window.setTimeout(() => {
                    if (count > assets.length) {
                        count = assets.length

                        if (count === 0) {
                            return
                        }
                    }

                    const fragment = new DocumentFragment

                    while (count > 0) {
                        const link = makeLink(assets.shift())
                        fragment.append(link)
                        count--

                        if (assets.length) {
                            link.onload = () => loadNext(assets, 1)
                            link.onerror = () => loadNext(assets, 1)
                        }
                    }

                    document.head.append(fragment)
                })

                loadNext([], 3)
            }))
        </script>
        <!-- Print Styles -->
        <style>
            * {
                font-family: 'Times New Roman', Times, serif;
            }

            td,
            tbody,
            table,
            tr {
                vertical-align: top;
            }

            body {
                margin: 0;
                padding: 0;
                background: white;
            }

            @media print {
                @page {
                    size: A4 portrait;
                    margin: 0;
                }
            }

            ol {
                counter-reset: item;
            }

            ol li {
                display: flex;
                align-items: flex-start;
                counter-increment: item;
            }

            ol li::before {
                content: counter(item) '. ';
                margin-right: 3px;
                flex-shrink: 0;
            }

            .page {
                width: 202mm;
                position: relative;
                background: white;
                padding: 0% 2mm;
                transform: translateX(2%)
            }

            .page-1 .content-wrapper {
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                position: relative;
                z-index: 1;
            }
        </style>
    <style>

    #nprogress {
      pointer-events: none;
    }

    #nprogress .bar {
      background: var(--livewire-progress-bar-color, #29d);

      position: fixed;
      z-index: 1031;
      top: 0;
      left: 0;

      width: 100%;
      height: 2px;
    }

    /* Fancy blur effect */
    #nprogress .peg {
      display: block;
      position: absolute;
      right: 0px;
      width: 100px;
      height: 100%;
      box-shadow: 0 0 10px var(--livewire-progress-bar-color, #29d), 0 0 5px var(--livewire-progress-bar-color, #29d);
      opacity: 1.0;

      -webkit-transform: rotate(3deg) translate(0px, -4px);
          -ms-transform: rotate(3deg) translate(0px, -4px);
              transform: rotate(3deg) translate(0px, -4px);
    }

    /* Remove these to get rid of the spinner */
    #nprogress .spinner {
      display: block;
      position: fixed;
      z-index: 1031;
      top: 15px;
      right: 15px;
    }

    #nprogress .spinner-icon {
      width: 18px;
      height: 18px;
      box-sizing: border-box;

      border: solid 2px transparent;
      border-top-color: var(--livewire-progress-bar-color, #29d);
      border-left-color: var(--livewire-progress-bar-color, #29d);
      border-radius: 50%;

      -webkit-animation: nprogress-spinner 400ms linear infinite;
              animation: nprogress-spinner 400ms linear infinite;
    }

    .nprogress-custom-parent {
      overflow: hidden;
      position: relative;
    }

    .nprogress-custom-parent #nprogress .spinner,
    .nprogress-custom-parent #nprogress .bar {
      position: absolute;
    }

    @-webkit-keyframes nprogress-spinner {
      0%   { -webkit-transform: rotate(0deg); }
      100% { -webkit-transform: rotate(360deg); }
    }
    @keyframes nprogress-spinner {
      0%   { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    </style></head>

    <body>
    <div>
        <div class="page">
            <div class="content-wrapper">
                <!-- Header Grid: 3 columns -->
                <div class="mt-5 mb-4 grid grid-cols-12">
                    <div class="col-span-4 flex items-center justify-start">
                        <img alt="Gapala" class="w-[140px] object-contain" src="{{ asset('assets/images/logo/gapala-logo.png') }}">
                    </div>

                    <div class="col-span-4 text-center">
                        <div class="text-lg font-bold">BUKTI PELUNASAN</div>
                        <div class="mt-1 text-base font-bold">{{ $transaction->number ?? '-' }}</div>
                        <p class="text-muted small"><i class="bi bi-printer"></i> {{ $printCount }}</p>
                    </div>

                    <div class="col-span-4 justify-end text-right">
                        <div class="text-xs font-bold">TERDAFTAR DAN</div>
                        <div class="text-xs font-bold">DIAWASI OLEH</div>
                        <div class="flex justify-end text-right">
                            <img alt="Gapala" class="w-[140px] object-contain" src="{{ asset('assets/images/ojk-logo.png') }}">
                        </div>
                    </div>
                </div>

                <!-- Receipt -->
                <div class="relative border-4 border-black p-4">
                    <div class="grid grid-cols-12 gap-2">
                        <div class="col-span-8">
                            <table class="w-full text-sm">
                                <tbody>
                                    <tr>
                                        <td class="w-36 py-1">Nama Nasabah</td>
                                        <td class="w-4 py-1">:</td>
                                        <td class="py-1">{{ $loan->customer->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-36 py-1">Nama Barang</td>
                                        <td class="w-4 py-1">:</td>
                                        <td class="py-1">{{ $collateralName }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Pinjaman Pokok Terakhir</td>
                                        <td class="py-1">:</td>
                                        <td class="py-1">Rp {{ number_format($transaction->amount_pinjaman ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Bunga Pinjaman</td>
                                        <td class="py-1">:</td>
                                        <td class="py-1">{{ $transaction->rate_interest ?? $loan->rate_loan_interest ?? 0 }}% (Rp. {{ number_format($transaction->amount_interest ?? 0, 0, ',', '.') }})</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Denda Pinjaman</td>
                                        <td class="py-1">:</td>
                                        <td class="py-1">Rp. {{ number_format($transaction->amount_denda ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-span-4">
                            <table class="w-full text-sm">
                                <tbody>
                                    <tr>
                                        <td class="py-1 font-semibold">Tanggal Transaksi</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">{{ $transaction->invoice_date?->format('d/m/Y') ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 pt-3 font-semibold">Tanggal Jatuh Tempo</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">{{ $loan->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="py-1" style="border-color: rgb(214, 214, 214)">
                    <table class="w-full text-sm">
                        <thead>
                            <tr>
                                <th class="text-left text-sm font-bold">Jumlah Dibayar</th>
                                <th class="text-left text-sm font-bold">Pokok Berkurang</th>
                                <th class="text-left text-sm font-bold">Bunga Berkurang</th>
                                @if($transaction->pawn_scheme_code == 'gold_weight_based')
                                    <th class="text-left text-sm font-bold">Penurunan Harga Emas</th>
                                @endif
                                <th class="text-left text-sm font-bold">Denda Berkurang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-1"><strong>Rp {{ number_format($transaction->total_bayar ?? 0, 0, ',', '.') }}</strong></td>
                                <td class="py-1">Rp -{{ number_format($transaction->total_bayar - $transaction->amount_interest - $transaction->amount_setor - $transaction->amount_denda ?? 0, 0, ',', '.') }}</td>
                                <td class="py-1">Rp -{{ number_format($transaction->amount_interest ?? 0, 0, ',', '.') }}</td>
                                 @if($transaction->pawn_scheme_code == 'gold_weight_based')
                                    <td class="py-1">
                                        Rp -{{ number_format($transaction->amount_setor ?? 0, 0, ',', '.') }}
                                    </td>
                                @endif
                                <td class="py-1">Rp -{{ number_format($transaction->amount_denda ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Note -->
                    <div class="mt-2 text-xs">
                        <div class="mb-1 font-bold">NOTA TRANSAKSI INI MERUPAKAN BUKTI YANG TIDAK TERPISAHKAN DARI SBG.</div>
                        <div class="">Saya telah mengerti atas penjelasan dan menyetujui persyaratan yang telah disampaikan oleh petugas.</div>
                        <div>Terima Kasih atas kepercayaan Anda.</div>
                    </div>

                    <!-- Signatures -->
                    <div class="mt-4 flex justify-between">
                        <div class="w-2/5 text-center">
                            <div class="mb-[40px] font-bold">Tanda Tangan Nasabah</div>
                            <div>(.............................................)</div>
                        </div>
                        <div class="w-2/5 text-center">
                            <div class="mb-[40px] font-bold">Tanda Tangan Petugas</div>
                            <div>(.............................................)</div>
                        </div>
                    </div>
                </div>

                <!-- Jika ada copy kedua, ulangi block di atas dengan variabel yang sama -->
                <hr style="border-top: 1px solid rgb(0, 0, 0);margin: 30px 0 30px 0;">

                <div class=" mb-4 grid grid-cols-12">
                    <div class="col-span-4 flex items-center justify-start">
                        <img alt="Gapala" class="w-[140px] object-contain" src="{{ asset('assets/images/logo/gapala-logo.png') }}">
                    </div>
                    <div class="col-span-4 text-center">
                        <div class="text-lg font-bold">BUKTI PELUNASAN</div>
                        <div class="mt-1 text-base font-bold">{{ $transaction->number ?? '-' }}</div>
                        <p class="text-muted small"><i class="bi bi-printer"></i> {{ $printCount }}</p>
                    </div>
                    <div class="col-span-4 justify-end text-right">
                        <div class="text-xs font-bold">TERDAFTAR DAN</div>
                        <div class="text-xs font-bold">DIAWASI OLEH</div>
                        <div class="flex justify-end text-right">
                            <img alt="Gapala" class="w-[140px] object-contain" src="{{ asset('assets/images/ojk-logo.png') }}">
                        </div>
                    </div>
                </div>

                <div class="relative border-4 border-black p-4">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-8">
                            <table class="w-full text-sm">
                                <tbody>
                                    <tr>
                                        <td class="w-36 py-1">Nama Nasabah</td>
                                        <td class="w-4 py-1">:</td>
                                        <td class="py-1">{{ $loan->customer->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-36 py-1">Nama Barang</td>
                                        <td class="w-4 py-1">:</td>
                                        <td class="py-1">{{ $collateralName }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Pinjaman Pokok Terakhir</td>
                                        <td class="py-1">:</td>
                                        <td class="py-1">Rp {{ number_format($transaction->amount_pinjaman ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Bunga Pinjaman</td>
                                        <td class="py-1">:</td>
                                        <td class="py-1">{{ $transaction->rate_interest ?? $loan->rate_loan_interest ?? 0 }}%</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">Jumlah yang dibayar</td>
                                        <td class="py-1">:</td>
                                        <td class="py-1">Rp {{ number_format($transaction->total_bayar ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-span-4">
                            <table class="w-full text-sm">
                                <tbody>
                                    <tr>
                                        <td class="py-1 font-semibold">Tanggal Transaksi</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">{{ $transaction->invoice_date?->format('d/m/Y') ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1 pt-3 font-semibold">Tanggal Jatuh Tempo</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1">{{ $loan->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="py-1" style="border-color: rgb(214, 214, 214)">
                    <table class="w-full text-sm">
                        <thead>
                            <tr>
                                <th class="text-left text-sm font-bold">Jumlah Dibayar</th>
                                <th class="text-left text-sm font-bold">Pokok Berkurang</th>
                                <th class="text-left text-sm font-bold">Bunga Berkurang</th>
                                @if($transaction->pawn_scheme_code == 'gold_weight_based')
                                    <th class="text-left text-sm font-bold">Penurunan Harga Emas</th>
                                @endif
                                <th class="text-left text-sm font-bold">Denda Berkurang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-1"><strong>Rp {{ number_format($transaction->total_bayar ?? 0, 0, ',', '.') }}</strong></td>
                                <td class="py-1">Rp -{{ number_format($transaction->total_bayar - $transaction->amount_interest - $transaction->amount_setor - $transaction->amount_denda ?? 0, 0, ',', '.') }}</td>
                                <td class="py-1">Rp -{{ number_format($transaction->amount_interest ?? 0, 0, ',', '.') }}</td>
                                 @if($transaction->pawn_scheme_code == 'gold_weight_based')
                                    <td class="py-1">
                                        Rp -{{ number_format($transaction->amount_setor ?? 0, 0, ',', '.') }}
                                    </td>
                                @endif
                                <td class="py-1">Rp -{{ number_format($transaction->amount_denda ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Note -->
                    <div class="mt-2 text-xs">
                        <div class="mb-1 font-bold">NOTA TRANSAKSI INI MERUPAKAN BUKTI YANG TIDAK TERPISAHKAN DARI SBG.</div>
                        <div class="">Saya telah mengerti atas penjelasan dan menyetujui persyaratan yang telah disampaikan oleh petugas.</div>
                        <div>Terima Kasih atas kepercayaan Anda.</div>
                    </div>

                    <!-- Signatures -->
                    <div class="mt-4 flex justify-between">
                        <div class="w-2/5 text-center">
                            <div class="mb-[40px] font-bold">Tanda Tangan Nasabah</div>
                            <div>(.............................................)</div>
                        </div>
                        <div class="w-2/5 text-center">
                            <div class="mb-[40px] font-bold">Tanda Tangan Petugas</div>
                            <div>(.............................................)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    window.onload = function() {
        window.print();
    }
</script>

</body>

</html>
