@extends('layouts.master')

@section('title', 'Coach Phỏng vấn')

@section('heading')
<form action="{{ route('coaching.coach_student.summary') }}" method="post" id="form">
    @csrf
    <div class="row">
        <div class="col-12 col-sm-2">
            {{ __('Tổng quan') }}
        </div>
        <div class="col-12 col-sm-6">
            <div class="row justify-content-end">
                <div class="col-12 col-sm-2">
                    <label class="h6" for="student_id">{{ __('student') }}</label>
                </div>
                <div class="col-12 col-sm-auto">
                    <select id="student_id" name="student_id" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Tìm kiếm học viên --</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->user_id }}" @if ($student->user_id == $selected_student) selected
                            @endif>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</form>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-8">
            <div class="card card-default">
                <div class="card-body">
                    <table id="table" class="table table-bordered table-striped">
                        <colgroup>
                            <col style="width:10%;">
                            <col style="width:50%;">
                            <col style="width:40%;">
                        </colgroup>
                        <thead style="text-align: center">
                            <tr>
                                <th class="text-center align-middle">{{ __('STT') }}</th>
                                <th class="text-center align-middle">{{ __('Hình thức coach') }}</th>
                                <th class="text-center align-middle">{{ __('Kết quả đạt') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($data as $data)
                                <tr>
                                    <td class="text-center">{{ $i++ }}</td>
                                    <td>{{ $data['coach_type_name'] }}</td>
                                    <td class="text-center">
                                        {{ $data['passed_question'] }}/{{ $data['total_question'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="/plugins/select2/select2-bootstrap4-theme/select2-bootstrap4.min.css">

<style>
    /* Khung Select2 */
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #ced4da !important;
        border-radius: 4px !important;
        background-color: #fff !important;

        display: flex !important;
        align-items: center !important;

        position: relative !important;
    }

    /* Tên học viên */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        display: flex !important;
        align-items: center !important;

        height: 100% !important;
        line-height: normal !important;

        padding-left: 12px !important;
        padding-right: 55px !important;

        font-size: 14px !important;
        color: #495057 !important;
        float: none !important;
        width: 100% !important;
    }

    /* Dấu X */
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 25px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 18px !important;
        z-index: 2;
    }

    /* Mũi tên */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        top: 0 !important;
        right: 3px !important;
    }
</style>
@stop

@section('js')
<script src="/plugins/select2/js/select2.full.min.js"></script>

<script>
    $(function () {

        // Khởi tạo tìm kiếm học viên
        $('#student_id').select2({
            placeholder: '-- Tìm kiếm học viên --',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function () {
                    return 'Không tìm thấy học viên phù hợp';
                }
            }
        });

        // Khởi tạo DataTables
        $("#table").DataTable({
            lengthChange: false,
            pageLength: 20,
            searching: false,
            autoWidth: false,
            ordering: false,
            paging: false,
            scrollCollapse: true,
            scrollX: true,
            scrollY: 500,
            language: {
                url: '/plugins/datatables/vi.json'
            },
        }).buttons().container().appendTo('#table_wrapper .col-md-6:eq(0)');

    });
</script>
@stop