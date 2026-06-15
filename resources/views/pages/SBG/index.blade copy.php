<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="ie=edge" http-equiv="X-UA-Compatible">
        <title>Surat Bukti Gadai</title>

        <link rel="preload" as="style" href="{{ asset('css/sbg.css') }}"><link rel="modulepreload" as="script" href="{{ asset('js/sbg.js') }}"><link rel="stylesheet" href="{{ asset('css/sbg.css') }}" data-navigate-track="reload">

        <script type="module" src="{{ asset('js/sbg.js') }}" data-navigate-track="reload"></script>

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
        <style>
            @font-face {
                font-family: 'Times New Roman';
                src: local('Times New Roman'), url("data:font/truetype;base64,{{ $fontBase64['normal'] }}") format('truetype');
                font-weight: normal;
                font-style: normal;
            }

            * {
                font-family: 'Times New Roman', Times, serif;
            }

            .a4-portrait {
                width: 210mm;
                height: 297mm;
                background: white;
                margin: auto;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                box-sizing: border-box;
            }

            .half-page {
                width: 297mm;
                height: 148.5mm;
                transform: scale(0.71);
                transform-origin: top left;
                margin: 0;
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

            .page {
                width: 297mm;
                height: 210mm;
                position: relative;
                background: white;
            }

            .page-1 .border-frame {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 1000;
            }

            .page-1 .border-frame img {
                width: 100%;
                height: 140%;
                object-fit: fill;
            }

            .page-1 .content-wrapper {
                padding: 17.5mm;
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                position: relative;
                z-index: 1;
            }

            .page-2 .content-wrapper {
                padding: 10mm;
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                position: relative;
            }

            .half-page.page-2 {
                transform: rotate(180deg) scale(0.75);
                transform-origin: center center;
                position: relative;
                left: 50%;
                top: 31%;
                translate: -50% -50%;
            }

            .half-page.page-1{
                position: relative;
                top: 1%;
            }

            @media print {
                @page {
                    size: A4 portrait;
                    margin: 0;
                }
                .a4-portrait {
                    width: 210mm;
                    height: 297mm;
                }
            }

            /* Optional: jika ingin memberi jarak antar page */
            .half-page + .half-page {
                margin-top: 2mm;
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
        </style>
    </head>

    <body>
        <div class="a4-portrait">
            <div class="half-page page-1">
            <div class="border-frame">
                <img alt="Border" src="{{ asset('assets/images/border.png') }}">
            </div>

            <div class="content-wrapper">
                <div class="grid grid-cols-12">
                    <div class="col-span-8 border-r border-t">
                        <div class="border-b border-l px-4 py-5">
                            <h1 class="text-center text-3xl font-bold">SURAT BUKTI GADAI</h1>
                            <div class="grid grid-cols-12 items-center gap-3">
                                <div class="col-span-3"><img alt="Logo Gapala" src="{{ asset('assets/images/logo/gapala-logo.png') }}"></div>
                                <div class="col-span-9">
                                    <h3 class="text-lg font-bold">No. SBG : 8/001/03/26</h3>
                                </div>
                            </div>
                            <div class="grid grid-cols-12 items-center">
                                <div class="col-span-7"></div>
                                <div class="col-span-5">
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td class="text-sm">Kode cabang</td>
                                                <td class="px-2 text-sm">:</td>
                                                <td class="text-sm">001</td>
                                            </tr>
                                            <tr>
                                                <td class="text-sm">Cabang</td>
                                                <td class="px-2 text-sm">:</td>
                                                <td class="text-sm">Polisi Istimewa</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12">
                            <div class="col-span-7 border-b border-l border-r">
                                <div class="p-4">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[80px] pb-1 text-sm">Nama</td>
                                                <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                                <td class="pb-1 text-sm">ricky wahyu setyawan</td>
                                            </tr>
                                            <tr>
                                                <td class="w-[80px] pb-1 text-sm">No. ID</td>
                                                <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                                <td class="pb-1 text-sm">3502070202020002</td>
                                            </tr>
                                            <tr class="h-[50px]">
                                                <td class="w-[80px] pb-1 text-sm">Alamat</td>
                                                <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                                <td class="pb-1 text-[11px]">Mca, Sumorame, Candi, Kabupaten Sidoarjo, Jawa Timur</td>
                                            </tr>
                                            <tr class="h-[40px]">
                                                <td class="w-[80px] pb-1 text-sm">No. Telp (HP)</td>
                                                <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                                <td class="pb-1 text-sm">085158977276</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-span-5">
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">No. CIF</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">001.3502070202</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">Tanggal Kredit</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">07/03/2026</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">Tanggal Jatuh Tempo</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">14/03/2026</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b p-2">
                                    <div class="h-[44px]">
                                        <table class="w-full">
                                            <tbody>
                                                <tr>
                                                    <td class="w-[120px] text-sm">Tanggal Penjualan</td>
                                                    <td class="w-[10px] px-2 text-sm">:</td>
                                                    <td class="text-sm">29/03/2026</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-12">
                            <div class="col-span-7 border-b border-l border-r">
                                <div class="h-[148px] border-b p-4">
                                    <table class="mb-1 w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[134px] text-sm">Uraian Barang Jaminan</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm"><strong>Iphone 16 Pro Max 512GB</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="space-y-1 text-sm">
                                        <div class="flex gap-1">
                                            <div>
                                                <div><span class="font-bold">Merek:</span> apple</div>
                                            </div>
                                            <div>
                                                <div><span class="font-bold">Kategori:</span> Elektronik</div>
                                            </div>
                                            <div>
                                                <div><span class="font-bold">S/N:</span> 122222</div>
                                            </div>
                                        </div>
                                                                            </div>
                                </div>
                                <div class="grid grid-cols-12">
                                    <div class="col-span-4 border-r">
                                        <div class="h-[166px] text-center">
                                            <span class="text-sm">Penaksir</span>
                                        </div>
                                    </div>
                                    <div class="col-span-4 border-r">
                                        <div class="h-[166px] text-center">
                                            <span class="text-sm">Pemutus Pinjaman</span>
                                        </div>
                                    </div>
                                    <div class="col-span-4">
                                        <div class="h-[166px] text-center">
                                            <span class="text-sm">Nasabah</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-5">
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">Taksiran</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">
                                                    <div class="flex w-full gap-3">
                                                        <div>Rp.</div>
                                                        <div class="ml-auto text-right">15.862.500</div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">Pinjaman</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">
                                                    <div class="flex w-full gap-3">
                                                        <div>Rp.</div>
                                                        <div class="ml-auto text-right">729.000</div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">Biaya Jasa</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">
                                                    <div class="flex w-full gap-3">
                                                        <div>Rp.</div>
                                                        <div class="ml-auto text-right">10.935</div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b p-2">
                                    <table class="w-full">
                                        <tbody>
                                            <tr>
                                                <td class="w-[120px] text-sm">Biaya Administrasi</td>
                                                <td class="w-[10px] px-2 text-sm">:</td>
                                                <td class="text-sm">
                                                    <div class="flex w-full gap-3">
                                                        <div>Rp.</div>
                                                        <div class="ml-auto text-right">0</div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="border-b px-2">
                                    <div class="h-[168px] pt-2">
                                        <p class="text-justify text-sm">Dengan menandatangani Surat Bukti Gadai (SBG) ini, kedua belah pihak sepakat dan setuju untuk tunduk dan mematuhi seluruh ketentuan serta Perjanjian Gadai sebagaimana yang tertera di Surat Bukti Gadai (SBG) ini.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-4 border-b border-r border-t">
                        <div class="border-b px-4 py-5">
                            <h1 class="text-center text-3xl font-bold">KITIR LUAR</h1>
                        </div>
                        <div class="p-3">
                            <table class="w-full">
                                <tbody>
                                    <tr class="h-[40px]">
                                        <td class="w-[147px] pb-1 text-sm font-bold">No. SBG</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">8/001/03/26</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[147px] pb-1 text-sm">Nama</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">ricky wahyu setyawan</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[147px] pb-1 text-sm">No. ID</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">3502070202020002</td>
                                    </tr>
                                    <tr class="h-[80px]">
                                        <td class="w-[147px] pb-1 text-sm">Alamat</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-[11px]">Mca, Sumorame, Candi, Kabupaten Sidoarjo, Jawa Timur</td>
                                    </tr>
                                    <tr class="h-[40px]">
                                        <td class="w-[147px] pb-1 text-sm">No. CIF</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">001.3502070202</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[147px] pb-1 text-sm">Tanggal Penjualan</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">29/03/2026</td>
                                    </tr>
                                    <tr class="h-[70px]">
                                        <td class="w-[147px] pb-1 text-sm">Tanggal Kredit</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">07/03/2026</td>
                                    </tr>
                                    <tr class="h-[100px]">
                                        <td class="w-[147px] pb-1 text-sm font-bold">Uraian Barang Jaminan</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">Iphone 16 Pro Max 512GB - apple</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[147px] pb-1 text-sm">Taksiran</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">
                                            <div class="flex w-full gap-3">
                                                <div>Rp.</div>
                                                <div class="ml-auto text-right">15.862.500</div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="h-[80px]">
                                        <td class="w-[147px] pb-1 text-sm">Pinjaman</td>
                                        <td class="w-[10px] px-2 pb-1 text-sm">:</td>
                                        <td class="text-sm">
                                            <div class="flex w-full gap-3">
                                                <div>Rp.</div>
                                                <div class="ml-auto text-right">729.000</div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="w-[147px] text-sm">Tanggal Jatuh Tempo</td>
                                        <td class="w-[10px] px-2 text-sm">:</td>
                                        <td class="text-sm">14/03/2026</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="half-page page-2">
            <div class="content-wrapper">
                <div class="grid grid-cols-12 border">
                    <div class="col-span-4 border-r">
                        <div class="flex justify-center border-b p-3 text-center">
                            <img alt="Logo Gapala" class="w-[100px] object-contain" src="{{ asset('assets/images/logo/gapala-logo.png') }}">
                        </div>
                        <div class="border-b p-3">
                            <div class="text-center">
                                <p class="text-sm font-bold">SURAT KUASA</p>
                            </div>
                            <table>
                                <tbody>
                                    <tr>
                                        <td class="w-[80px] text-xs">Pada Tanggal</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-xs">10/03/2026</td>
                                    </tr>
                                    <tr>
                                        <td class="text-xs">Dengan Ini Saya</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[80px] text-xs">Nama</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-xs">ricky wahyu setyawan</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[80px] text-xs">Alamat</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-[11px]">Mca, Sumorame, Candi, Kabupaten Sidoarjo, Jawa Timur</td>
                                    </tr>
                                    <tr>
                                        <td class="w-[80px] text-xs">No. KTP</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-xs">3502070202020002</td>
                                    </tr>
                                </tbody>
                            </table>
                            <p class="my-1 text-justify text-xs">memberikan kuasa untuk Perpanjangan Gadai/ Tambah Uang Pinjaman/ Mengangsur /Pelunasan dan menerima barang jaminan / Pengambilan Uang, kepada:</p>
                            <table>
                                <tbody>
                                    <tr>
                                        <td class="text-xs">Nama</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-xs">...................................</td>
                                    </tr>
                                    <tr>
                                        <td class="text-xs">Alamat</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-xs">...................................</td>
                                    </tr>
                                    <tr>
                                        <td class="text-xs">No. KTP</td>
                                        <td class="px-2 text-xs">:</td>
                                        <td class="text-xs">...................................</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="text-xs">Yang selanjutnya disebut sebagai Penerima Kuasa.</span>
                            <div class="grid grid-cols-12">
                                <div class="col-span-6">
                                    <div class="text-center">
                                        <div class="mb-6">
                                            <span class="text-xs">Pemberi Kuasa</span>
                                        </div>
                                        <span class="text-xs">(......................)</span>
                                    </div>
                                </div>
                                <div class="col-span-6">
                                    <div class="text-center">
                                        <div class="mb-6">
                                            <span class="text-xs">Penerima Kuasa</span>
                                        </div>
                                        <span class="text-xs">(......................)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-b p-3">
                            <div class="text-center">
                                <div class="mb-10">
                                    <p class="text-sm font-bold">BUKTI PENYERAHAN BARANG JAMINAN/UANG KELEBIHAN</p>
                                </div>
                                <div class="text-xs">(...........................................)</div>
                                <div class="text-xs">Nasabah</div>
                            </div>
                        </div>
                        <div class="p-3">
                            <div class="text-center">
                                <p class="text-sm font-bold">PEMBERIAN KUASA PENJUALAN BARANG JAMINAN</p>
                            </div>
                            <div class="my-1">
                                <p class="text-justify text-xs">Dengan ini saya memberikan kuasa kepada PT. GADAI PASTI LANCAR untuk melakukan penjualan barang jaminan saya bila tidak mampu menyelesaikan pinjaman.</p>
                            </div>
                            <div class="grid grid-cols-12">
                                <div class="col-span-6">
                                    <div class="text-center">
                                        <div class="mb-6">
                                            <span class="text-xs">Pemberi Kuasa</span>
                                        </div>
                                        <span class="text-xs">(......................)</span>
                                    </div>
                                </div>
                                <div class="col-span-6">
                                    <div class="text-center">
                                        <div class="mb-6">
                                            <span class="text-xs">Penerima Kuasa</span>
                                        </div>
                                        <span class="text-xs">(......................)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-8">
                        <div class="p-4">
                            <div class="mb-1 text-center">
                                <p class="text-sm font-bold">PERHATIAN</p>
                            </div>
                            <div class="mb-1">
                                <ol class="list-inside list-decimal text-justify text-[7px]">
                                    <li>Biaya Jasa dihitung bulanan (1 hari sampai dengan 30 hari) dan dikenakan biaya admin sebesar 0% dikenakan dari Jumlah Pinjaman.</li>
                                    <li>Jangka waktu gadai maksimum adalah 7 hari dan dapat diperpanjang selama 7 hari lagi.</li>
                                    <li>Barang jaminan yang telah dilunasi namun tidak langsung diambil maka akan dikenakan jasa titip sebesar 5% (hari 0 s/d hari ke-15) dan sebesar 10% (hari ke-16 s/d hari ke-30). Pengambilan barang harus di outlet GPL dengan menunjukkan KTP dan membawa Surat Bukti Gadai asli.</li>
                                </ol>
                            </div>
                            <div class="mb-1 text-center">
                                <p class="text-sm font-bold">PERJANJIAN UTANG PIUTANG DENGAN JAMINAN GADAI</p>
                            </div>
                            <div>
                                <ol class="list-inside list-decimal text-justify text-[7px]">
                                    <li>Nasabah menyetujui dan mengikuti peraturan dan prosedur yang dibuat PT Gadai Pasti Lancar (GPL).</li>

                                    <li>Nasabah menyetujui uraian barang jaminan, besarnya nilai transaksi, jasa titip, admin, dan penalti yang tercantum di SBG.</li>

                                    <li>Nasabah memiliki pinjaman dan berkewajiban untuk membayar jasa titip, admin, penalti, dan pelunasan uang pinjaman yang berlaku di GPL.</li>

                                    <li>Nasabah bisa mengurangi pokok pinjaman dan/atau mengulang gadai dengan membayar kewajiban dimana dilakukan perjanjian tersebut. Mengacu POJK 31/20016, nasabah setuju jika pada saat pembayaran perpanjangan keempat, akan ada taksir ulang jaminan. Apabila terdapat selisih harga menurun dari taksiran awal dan terbaru, maka nasabah wajib membayar angsuran.</li>

                                    <li>Khusus nasabah yang meminjam dibawah nilai taksiran pinjaman maksimal, menyatakan menyetujui bahwa hanya meminjam sebagian.</li>

                                    <li>Jaminan yang telah dilunasi, wajib langsung diambil. Apabila tidak, maka perusahaan berhak mengenakan biaya jasa titip sesuai dengan aturan yang berlaku.</li>

                                    <li>Nasabah setuju pihak GPL hanya akan memberikan ganti rugi apabila mengalami kerusakan/ hilang yang tidak disebabkan oleh Force Majeure dan disebabkan karena kelalain GPL. Ganti rugi jaminan diberikan setelah nasabah membayar jasa maupun denda yang telah dikenakan dan akan diganti senilai harga taksir maksimal pada saat awal gadai, namun barang jaminan yang rusak menjadi milik GPL. Hal ini sesuai dengan Pasal 25 POJK Nomor 31/POJK.05/2016 tentang Usaha Pergadaian. Nasabah menyadari barang jaminan nasabah khususnya elektronik memiliki usia pakai yang bisa mengalami kerusakan sewaktu-waktu pada saat penyimpanan, dan menyetujui apabila ada perubahan, perbedaan atau kerusakan jaminan secara fisik maupun software saat awal gadai, hal tersebut merupakan tanggung jawab nasabah. Demi keamanan barang jaminan dan outlet, GPL melakukan perawatan serta pemeliharaan secara berkala dengan melakukan pengisian daya baterai terhadap barang jaminan dan pihak GPL tidak menggunakan aset yang dijadikan jaminan.</li>

                                    <li>Nasabah dapat melakukan Perpanjangan Gadai dengan memperhitungkan Bunga dan Biaya Administrasi yang masih harus dibayar. Jika terjadi penurunan Nilai Taksiran Barang Jaminan pada saat Perpanjangan Gadai maka nasabah wajib mengangsur Bunga Pinjaman dan sebagian dari Uang Pinjaman sesuai ketentuan yang tercantum pada Nota Transaksi.</li>

                                    <li>Hari ke-1 sampai ke-7 setelah Jatuh Tempo (JT), nasabah bisa memperpanjang dengan membayar jasa 10%, admin 1% serta denda 5% dari pinjaman. Nasabah dapat melunasi atau menjual barang jaminannya di GPL, dengan membayar jasa 10% dan denda 7% dari pinjaman.</li>

                                    <li>Nasabah menyetujui memberikan kuasa kepada pihak GPL untuk menjual jaminan apabila nasabah tidak memperpanjang atau melunasi pinjaman yang telah masuk hari ke-8 setelah tanggal Jatuh Tempo sesuai dengan pasal 25 POJK 31/2016.</li>

                                    <li>Jaminan yang lebih dari jatuh tempo H+8 yang tidak diperpanjang/dilunasi, maka semua data akan di format ulang/dihapus. Nasabah diminta untuk menyimpan dan menghapus data pribadi sebelum menjaminkan. Apabila nanti jaminan menjadi milik GPL karena tidak diperpanjang, maka GPL tidak bertanggung jawab apabila ada kebocoran data milik nasabah dikarenakan pihak GPL sudah meminta nasabah untuk menyimpan dan menghapus data terlebih dahulu.</li>

                                    <li>Apabila barang jaminan belum terjual setelah 14 (empat belas) hari, maka GPL akan melelang barang jaminan.</li>

                                    <li>Barang Jaminan yang tertera di SBG adalah benar milik nasabah dan/atau kepemilikan sebagaimana pasal 1977 KUH Perdata dan menjamin bukan berasal dari kejahatan, tidak dalam objek sengketa dan/atau sita jaminan. Dan karenanya, membebaskan GPL dari segala tuntutan dan/atau gugatan dari pihak manapun (termasuk ahli waris nasabah).</li>

                                    <li>Nasabah bersedia melunasi barang jaminan jika ternyata barang jaminan tersebut menjadi barang bukti dalam proses hukum.</li>

                                    <li>Nasabah bisa mendapatkan pengembalian uang kelebihan apabila telah dilakukan penjualan barang jaminan yang telah jatuh tempo dengan ketentuan harga laku - sisa pinjaman - 20% dari nilai sisa pinjaman. Pemberitahuan bisa dilihat di cabang. Jika terdapat uang kelebihan, maka nasabah dapat mengambil dengan cara transfer/ tunai di unit layanan (outlet). Jangka waktu terakhir pengambilan uang kelebihan adalah 365 hari setelah pemberitahuan kepada nasabah. Jika lewat waktu pengambilan uang kelebihan, nasabah menyatakan setuju untuk menyalurkan uang tersebut kepada dana kepedulian sosial atau sejenisnya yang pelaksanaannya diserahkan kepada GPL.</li>

                                    <li>Nasabah menyetujui bahwa jaminan tidak memiliki aplikasi pembiayaan. Jika jaminan nasabah terdapat aplikasi dan tunggakan pembiayaan, maka GPL berhak untuk menuntut nasabah kejalur hukum, meminta ganti rugi.</li>

                                    <li>Nasabah menyetujui apabila barang jaminan adalah asli dan bukan replika. Apabila menemukan barang jaminan ada replika, maka perusahaan akan berhak menuntut nasabah untuk mengganti rugi dan membawa kejalur hukum.</li>

                                    <li>Nasabah dapat datang sendiri untuk melakukan perpanjangan gadai, mengangsur uang pinjaman, pelunasan dan menerima barang jaminan, dan menerima kelebihan uang lelang, atau dengan surat kuasa asli dari nasabah, tanda tangan diatas meterai disertai KTP asli penerima kuasa tersebut.</li>

                                    <li>Nasabah atau kuasanya harus datang ke kantor cabang/unit penerbit Surat Bukti Gadai (SBG) untuk hal pengambilan Barang Jaminan dan Uang Kelebihan Lelang.</li>

                                    <li>Bilamana nasabah meninggal dunia pada saat perjanjian gadai sebelum/sesudah jatuh tempo, maka ahli waris/ anggota keluarga dalam satu Kartu Keluarga diwajibkan untuk membayar pokok pinjaman beserta jasa dan denda untuk dapat melakukan pelunasan gadai, dan tidak dapat melakukan perpanjangan gadai.</li>

                                    <li>Nasabah menyetujui nilai taksiran maksimal yang tertera di SBG adalah nilai harga pasaran barang saat awal gadai.</li>

                                    <li>Nasabah telah membaca, memahami dan menyetujui secara penuh ketentutan-ketentuan tersebut diatas.</li>
                                </ol>
                            </div>
                            <div class="mt-1 text-[7px]">
                                <p>Demikian perjanjian ini berdasat dan mengikat GPL dengan Nasabah sejak Surat Bukti Gadai (SBG) ini ditandatangani oleh kedua belah pihak.</p>
                            </div>
                            <div class="grid grid-cols-12">
                                <div class="col-span-8"></div>
                                <div class="col-span-2">
                                    <div class="text-center">
                                        <div class="mb-6">
                                            <span class="text-[7px]">Nasabah</span>
                                        </div>
                                        <span class="text-[7px]">(ricky wahyu setyawan)</span>
                                    </div>
                                </div>
                                <div class="col-span-2">
                                    <div class="text-center">
                                        <div class="mb-[27px]">
                                            <p class="block text-[7px]">Surabaya, 7 Maret 2026</p>
                                            <p class="text-[7px]">PT. Gadai Pasti Lancar</p>
                                        </div>
                                        <span class="text-[7px]">(..........................................)</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2">
                                <div class="mb-1 text-center">
                                    <h3 class="text-sm font-bold">MEKANISME PENGADUAN</h3>
                                </div>
                                <div class="space-y-1 text-xs">
                                    <ol class="list-inside list-decimal text-[7px]">
                                        <li>Nasabah wajib datang secara langsung ke kantor GPL dengan membawa kartu identitas diri (asli) dan Surat Bukti Gadai (SBG).</li>
                                        <li>Nasabah mengisi form pengaduan yang disediakan oleh GPL dan menyerahkan bukti-bukti yang berkaitan.</li>
                                        <li>PT. Gadai Pasti Lancar akan melakukan Analisa dokumen dan keterangan-keterangan yang dihubungkan dengan waktu selama 30 hari kerja.</li>
                                        <li>Hasil analisa akan dikomunikasikan kepada nasabah secara langsung dengan jadwal yang disepakati untuk mendapatkan penanganan-an waktu.</li>
                                        <li>Jika tidak mencapai kesepakatan, maka Nasabah dapat menunjuk Lembaga alternatif penyelesaian sengketa atau Otoritas Jasa Keuangan untuk memfasilitasi penyelesaian sengketa.</li>
                                        <li>Surat Bukti Gadai hanya ditampon dengan baik jika hilang harga melayani kepada tim GPL.</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
