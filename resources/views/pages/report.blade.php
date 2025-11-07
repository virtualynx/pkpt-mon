@extends('app')

@section('title', 'Laporan Kepatuhan PKPT')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="text-center mb-4">
        {{-- <h4 class="fw-bold mb-1">INSPEKTORAT JENDERAL</h4>
        <h5 class="mb-1">REKAPITULASI KEPATUHAN PELAKSANAAN PKPT INSPEKTORAT II</h5>
        <h6 class="mb-2">SEMESTER I</h6>
        <p class="text-muted mb-0">Pertanggal: {{ now()->format('d F Y') }}</p> --}}

        <h4 class="fw-bold mb-1">REKAPITULASI KEPATUHAN PELAKSANAAN PKPT</h4>
    </div>

    {{-- Filter --}}
    <div class="row g-3 align-items-end mb-4">
        <div class="col-md-6">
            <label for="unit">Unit</label>
            <select id="unit" class="form-control">
                @if (count($units) > 0)
                    <option value="-">All</option>
                @endif
                @foreach($units as $unit)
                    <option value="{{ $unit->unit_id }}">{{ $unit->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row g-3 align-items-end mb-4">
        <div class="col-md-2">
            <label for="year" class="form-label fw-bold">Tahun</label>
            <input type="number" id="year" class="form-control" value="{{ now()->year }}">
        </div>
        <div class="col-md-3">
            <label for="periode" class="form-label fw-bold">Periode</label>
            <select id="periode" class="form-select">
                <option value="semester-1">Semester 1</option>
                <option value="semester-2" selected>Semester 2</option>
                <option value="01">Januari</option>
                <option value="02">Februari</option>
                <option value="03">Maret</option>
                <option value="04">April</option>
                <option value="05">Mei</option>
                <option value="06">Juni</option>
                <option value="07">Juli</option>
                <option value="08">Agustus</option>
                <option value="09">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
        </div>
        <div class="col-md-2">
            <button id="btnFilter" class="btn btn-primary w-100">Tampilkan</button>
        </div>
        <div class="col-md-2">
            <button id="btnDownload" class="btn btn-success w-100">
                <i class="bi bi-download"></i> Excel
            </button>
        </div>
    </div>

    {{-- Table --}}
    <style>
        .unused-column {
            background-color: #e9ecef !important;
            border: 1px dashed #e9ecef;
        }
        .summary-header {
            background-color: #33d6ff !important;
            border: 2px;
        }
        .summary-column {
            background-color: #99ebff !important;
            border: 2px;
        }
    </style>
    <div class="table-responsive">
        <table id="reportTable" class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th rowspan="2">NO</th>
                    <th rowspan="2">Kegiatan</th>
                    <th rowspan="2">PKPT / Non</th>
                    <th rowspan="2">Tanggal Perencanaan</th>
                    <th rowspan="2">Tanggal Realisasi</th>
                    <th colspan="2">Perencanaan</th>
                    <th colspan="2">Realisasi</th>
                </tr>
                <tr>
                    <th>PKPT</th>
                    <th>Non PKPT</th>
                    <th>PKPT</th>
                    <th>Non PKPT</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="10" class="text-muted py-4">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tableBody = document.querySelector('#reportTable tbody');
            const btnFilter = document.querySelector('#btnFilter');
            const unitFilter = document.querySelector('#unit');
            const yearFilter = document.querySelector('#year');
            const periodeSelect = document.querySelector('#periode');

            // Initial load
            loadReport(unitFilter.value, yearFilter.value, periodeSelect.value);

            btnFilter.addEventListener('click', function() {
                loadReport(unitFilter.value, yearFilter.value, periodeSelect.value);
            });

            function loadReport(unit_id, year, periode) {
                tableBody.innerHTML = `<tr><td colspan="10" class="text-muted py-4">Loading data...</td></tr>`;

                $.ajax({
                    url: "{{ url('api/sched/report') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        unit_id: unit_id,
                        year: year,
                        periode: periode
                    },
                    success: function(res) {
                        if (!res.data.length) {
                            tableBody.innerHTML = `<tr><td colspan="10" class="text-muted py-4">Tidak ada data</td></tr>`;
                            return;
                        }

                        const data = res.data;

                        let totalPkptPlan = 0.0;
                        let totalNonPkptPlan = 0.0;
                        let totalPkptRealization = 0.0;
                        let totalNonPkptRealization = 0.0;

                        let content = '';
                        data.forEach((row, i) => {
                            if(row.is_pkpt==1){
                                totalPkptPlan += 1;
                                totalPkptRealization += row.scoring;
                            }else{
                                totalNonPkptPlan += 1;
                                totalNonPkptRealization += row.scoring;
                            }

                            content += `
                                <tr>
                                    <td>${i + 1}</td>
                                    <td>${row.name}</td>
                                    <td>${row.is_pkpt==1? `<span class="text-primary">PKPT</span>`: `<span class="text-secondary">Non-PKPT</span>` }</td>
                                    <td>${row.planning}</td>
                                    <td>${row.realization}</td>
                                    <td ${row.is_pkpt==1? '': 'class="unused-column"'}>${row.is_pkpt==1? ( row.scoring==0.5? '<i class="bi bi-check-circle" style="color: green;"></i>' : '<i class="bi bi-check" style="color: green;"></i>'): ''}</td>
                                    <td ${row.is_pkpt!=1? '': 'class="unused-column"'}>${row.is_pkpt!=1? ( row.scoring==0.5? '<i class="bi bi-check-circle" style="color: green;"></i>' : '<i class="bi bi-check" style="color: green;"></i>'): ''}</td>
                                    <td ${row.is_pkpt==1? '': 'class="unused-column"'}>${row.is_pkpt==1? row.scoring: ''}</td>
                                    <td ${row.is_pkpt!=1? '': 'class="unused-column"'}>${row.is_pkpt!=1? row.scoring: ''}</td>
                                </tr>
                            `;
                        });

                        // content += `
                        //     <tr>
                        //         <td colspan="5" class="summary-header">Total</td>
                        //         <td class="summary-column">${totalPkptPlan}</td>
                        //         <td class="summary-column">${totalNonPkptPlan}</td>
                        //         <td class="summary-column">${totalPkptRealization}</td>
                        //         <td class="summary-column">${totalNonPkptRealization}</td>
                        //     </tr>
                        //     <tr>
                        //         <td colspan="7" class="summary-header">Prosentase</td>
                        //         <td class="summary-column">${totalPkptRealization / totalPkptPlan * 100}%</td>
                        //         <td class="summary-column">${totalNonPkptRealization / totalNonPkptPlan * 100}%</td>
                        //     </tr>
                        // `;

                        content += `
                            <tr class="table-secondary fw-bold border-top">
                                <td colspan="5" class="text-end">Total</td>
                                <td>${ totalPkptPlan>0? totalPkptPlan: '-'}</td>
                                <td>${ totalNonPkptPlan>0? totalNonPkptPlan: '-'}</td>
                                <td>${ totalPkptPlan>0? totalPkptRealization: '-'}</td>
                                <td>${ totalNonPkptPlan>0? totalNonPkptRealization: '-'}</td>
                            </tr>
                            <tr class="table-info fw-semibold border-top">
                                <td colspan="7" class="text-end">Prosentase</td>
                                <td>${ totalPkptPlan>0? (totalPkptRealization / totalPkptPlan * 100).toFixed(2)+'%': '-'}</td>
                                <td>${ totalNonPkptPlan>0? (totalNonPkptRealization / totalNonPkptPlan * 100).toFixed(2)+'%': '-'}</td>
                            </tr>
                        `;

                        tableBody.innerHTML = content;

                        // tableBody.innerHTML = data.map((row, i) => `
                        //     <tr>
                        //         <td>${i + 1}</td>
                        //         <td>${row.name}</td>
                        //         <td>${row.is_pkpt==1? `<span class="text-primary">PKPT</span>`: `<span class="text-secondary">Non-PKPT</span>` }</td>
                        //         <td>${row.planning}</td>
                        //         <td>${row.realization}</td>
                        //         <td ${row.is_pkpt==1? '': 'class="unused-column"'}>${row.is_pkpt==1? ( row.scoring==0.5? '<i class="bi bi-check-circle" style="color: green;"></i>' : '<i class="bi bi-check" style="color: green;"></i>'): ''}</td>
                        //         <td ${row.is_pkpt!=1? '': 'class="unused-column"'}>${row.is_pkpt!=1? ( row.scoring==0.5? '<i class="bi bi-check-circle" style="color: green;"></i>' : '<i class="bi bi-check" style="color: green;"></i>'): ''}</td>
                        //         <td ${row.is_pkpt==1? '': 'class="unused-column"'}>${row.is_pkpt==1? row.scoring: ''}</td>
                        //         <td ${row.is_pkpt!=1? '': 'class="unused-column"'}>${row.is_pkpt!=1? row.scoring: ''}</td>
                        //     </tr>
                        // `).join('');
                    },
                    error: Utils.ajaxErrorHandler,
                    beforeSend: (xhr)=>{
                        Loading.show('Loading data...');
                    },
                    complete: (xhr, status)=>{
                        Loading.hide();
                    }
                });

                // fetch(`/api/reports?year=${year}&periode=${periode}`)
                //     .then(res => res.json())
                //     .then(data => {
                //         if (!data.length) {
                //             tableBody.innerHTML = `<tr><td colspan="10" class="text-muted py-4">Tidak ada data untuk periode ini.</td></tr>`;
                //             return;
                //         }

                //         tableBody.innerHTML = data.map((row, i) => `
                //             <tr>
                //                 <td>${i + 1}</td>
                //                 <td>${row.tanggal_awal || '-'}</td>
                //                 <td>${row.tanggal_akhir || '-'}</td>
                //                 <td class="text-start">${row.kegiatan || '-'}</td>
                //                 <td>${row.perencanaan_pkpt || '-'}</td>
                //                 <td>${row.perencanaan_nonpkpt || '-'}</td>
                //                 <td>${row.realisasi_pkpt || '-'}</td>
                //                 <td>${row.realisasi_nonpkpt || '-'}</td>
                //                 <td>${row.penilaian_pkpt || '-'}</td>
                //                 <td>${row.penilaian_nonpkpt || '-'}</td>
                //             </tr>
                //         `).join('');
                //     })
                //     .catch(err => {
                //         console.error(err);
                //         tableBody.innerHTML = `<tr><td colspan="10" class="text-danger py-4">Gagal memuat data.</td></tr>`;
                //     });
            }

            const btnDownload = document.querySelector('#btnDownload');
            btnDownload.addEventListener('click', function() {
                downloadExcel(unitFilter.value, yearFilter.value, periodeSelect.value);
            });

            function downloadExcel(unit_id, year, periode) {
                const url = "{{ url('api/sched/report-excel') }}" + 
                            `?unit_id=${unit_id}&year=${year}&periode=${periode}`;
                
                // Create temporary link to trigger download
                const link = document.createElement('a');
                link.href = url;
                link.download = `Laporan_Kepatuhan_PKPT_${year}_${periode}.xlsx`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    </script>
@endpush
