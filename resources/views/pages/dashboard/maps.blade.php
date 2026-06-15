<div class="col-xl-4">
    <!-- card -->
    <div class="card card-height-100">
        <div class="card-header align-items-center d-flex">
            <h4 class="card-title mb-0 flex-grow-1">Lokasi Cabang Gapala</h4>
            <div class="flex-shrink-0">
                {{--
                    <button type="button" class="btn btn-soft-primary btn-sm">
                    Export Laporan
                    </button>
                --}}
            </div>
        </div>
        <!-- end card header -->

        <!-- card body -->
        <div class="card-body">
            <div id="sales-by-locations" style="height: 269px"></div>
            <div class="px-2 py-2 mt-1">
                <div class="bg-secondary-subtle p-2 rounded-3 mb-1">
                    <p
                        class="mb-1"
                        style="cursor: pointer"
                        onclick="
                            goToBranch(
                                {{ $userBranchData->latitude }},
                                {{ $userBranchData->longitude }},
                                '{{ $userBranchData->name }}',
                            )
                        "
                    >
                        {{ $userBranchData->name }}
                    </p>
                </div>
                @foreach ($branches as $branch)
                    @if ($branch->id !== $userBranchData->id)
                        <div class="bg-primary-subtle p-2 rounded-3 mb-1">
                            <p
                                class="mb-1"
                                style="cursor: pointer"
                                onclick="
                                    goToBranch(
                                        {{ $branch->latitude }},
                                        {{ $branch->longitude }},
                                        '{{ $branch->name }}',
                                    )
                                "
                            >
                                {{ $branch->name }}
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
</div>
