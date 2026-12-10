@extends('layouts.master')

@section('title', 'Coach Phỏng vấn')

@section('heading')
<form action="{{ route('coaching.coach_student', $coach_type_id) }}" method="post" id="form">
    @csrf
    <div class="row">
        <div class="col-12 col-sm-6">
            @switch($coach_type_id)
            @case(1)
            {{ __('Coach Phỏng vấn') }}
            @break

            @case(2)
            {{ __('Coach Chủ đề') }}
            @break

            @case(3)
            {{ __('Coach Ngữ pháp Trung cấp') }}
            @break

            @case(4)
            {{ __('Coach Câu 51') }}
            @break

            @case(5)
            {{ __('Coach Câu 52') }}
            @break

            @case(6)
            {{ __('Coach Câu 53') }}
            @break

            @default
            @endswitch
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
        <div class="col-12">
            @if ($selected_student > 0)
            <form action="{{ route('coaching.student_result.update', [$selected_student, $coach_type_id]) }}"
                method="post" id="formSubmit">
                @csrf
                <div id="card-test" class="card card-default">
                    <div class="card-body">
                        <table id="table" class="table table-bordered table-striped">
                            <colgroup>
                                <col style="width:5%;">
                                <col style="width:5%;">
                                <col style="width:10%;">
                                <col style="width:35%;">
                                <col style="width:35%;">
                                <col style="width:10%;">
                            </colgroup>
                            <thead style="text-align: center">
                                <tr>
                                    <th class="text-center align-middle">{{ __('ID') }}</th>
                                    <th class="text-center align-middle">{{ __('Kết quả') }}</th>
                                    <th class="text-center align-middle">{{ __('coach_subject') }}</th>
                                    <th class="text-center align-middle">{{ __('coach_question') }}</th>
                                    <th class="text-center align-middle">{{ __('suggest_answer') }}</th>
                                    <th class="text-center align-middle">{{ __('point') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($coach_questions as $coach_question)
                                <tr>
                                    <td class="text-center align-top">
                                        <input type="checkbox" id="checkbox{{ $coach_question->id }}"
                                            value="{{ $coach_question->id }}"><br>{{ $coach_question->id }}
                                    </td>
                                    <td class="text-center align-top" id="result{{ $coach_question->id }}">
                                        {{ isset($coach_question->pass) ? $coach_question->pass : 'Chưa đạt' }}
                                    </td>
                                    <td class="text-center align-top">
                                        {{ $coach_question->coach_subject->subject_name }}
                                    </td>
                                    <td class="text-left ck-content align-top"
                                        id="question{{ $coach_question->id }}">
                                        {!! $coach_question->question !!}</td>
                                    <td class="text-left ck-content align-top">{!! $coach_question->suggest_answer !!}</td>
                                    <td class="text-center align-top"><input type="number"
                                            id="question{{ $coach_question->id }}"
                                            name="question{{ $coach_question->id }}" min="0"
                                            max="10" placeholder="0" value="{{ $coach_question->point }}"
                                            class="form-control text-center">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>

<!-- Modal -->
<form action="{{ route('coaching.assignment') }}" method="post" id="form-assignment">
    @csrf
    <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div id="modal1-content" class="modal-body">
                </div>
                <div class="modal-footer">
                    <div class="col-12 col-sm-2">
                        <label class="h6" for="student_id2">{{ __('student') }}</label>
                    </div>
                    <div class="col-12 col-sm-auto">
                        <select id="student_id2" name="student_id2" class="form-control">
                            <option value="">-- Tìm kiếm học viên --</option>
                            @foreach ($students as $student)
                            <option value="{{ $student->user_id }}">
                                {{ $student->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" id="question_assignment" name="question_assignment" value="">
                    <button type="submit" class="btn bg-olive ml-1">GIAO BÀI</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal -->
<div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="modal2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div id="modal2-content" class="modal-body p-0">
                <img class="modal-content" id="img02">
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" type="text/css" href="/ckeditor/ckeditor5.css" />
<link rel="stylesheet" type="text/css" href="/ckeditor/styles.css" />
<link rel="stylesheet" href="/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="/plugins/select2/select2-bootstrap4-theme/select2-bootstrap4.min.css">

<style>
    img {
        width: 100%;
    }
</style>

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
<!-- jquery-validation -->
<script src="/vendor/jquery-validation/jquery.validate.min.js"></script>
<script src="/vendor/jquery-validation/additional-methods.min.js"></script>

<script>
    $(function() {
        // Khởi tạo tìm kiếm học viên
        $('#student_id').select2({
            placeholder: '-- Tìm kiếm học viên --',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return 'Không tìm thấy học viên phù hợp';
                }
            }
        });

        // Khởi tạo tìm kiếm học viên
        $('#student_id2').select2({
            placeholder: '-- Tìm kiếm học viên --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modal1'),
            language: {
                noResults: function() {
                    return 'Không tìm thấy học viên phù hợp';
                }
            }
        });

        $('#form').validate({
            rules: {
                student_id: {
                    required: true,
                },
            },
            messages: {
                student_id: {
                    required: "{{ __('select_content') }}",
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.col-auto').append(error);

            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });

        $('#form-assignment').validate({
            rules: {
                student_id2: {
                    required: true,
                },
            },
            messages: {
                student_id2: {
                    required: "{{ __('select_content') }}",
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.col-12').append(error);

            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });
</script>

{{-- // Bảng dữ liệu --}}
<script>
    $(function() {
        $("#table").DataTable({
            fixedHeader: true,
            paging: false,
            responsive: true,
            dom: 'Bfrtip',
            buttons: [{
                    text: 'Cập nhật',
                    className: 'bg-olive',
                    action: function(e, dt, node, config) {
                        $('#table').dataTable().fnFilter('');
                        document.forms["formSubmit"].submit();
                    },
                },
                {
                    text: 'Copy',
                    className: 'bg-primary',
                    action: function(e, dt, node, config) {
                        xuatdulieu();
                    },
                }
            ],
            language: {
                url: '/plugins/datatables/vi.json'
            },
        }).buttons().container().appendTo('#table_wrapper .col-md-6:eq(0)');
    });
</script>

{{-- Phóng to ảnh --}}
<script>
    var images = document.querySelectorAll('.image img')
    var modalImg = document.getElementById("img02");


    for (var i = 0; i < images.length; i++) {
        images[i].setAttribute("data-toggle", "modal");
        images[i].setAttribute("data-target", "#modal2");
        images[i].addEventListener("click", imgClick, false);
    }

    // Get the modal
    function imgClick() {
        modalImg.src = this.src;
    }
</script>

<script>
    var checkbox = document.querySelectorAll('input[type=checkbox]')
    var modal1 = new bootstrap.Modal(document.getElementById('modal1'), {});
    var modal1_content = document.getElementById('modal1-content');
    var question_assignment = document.getElementById('question_assignment');

    function xuatdulieu() {
        modal1_content.innerHTML = '<div class="text-bold">ĐỀ BÀI</div>';
        for (var i = 0; i < checkbox.length; i++) {
            if (checkbox[i].checked == true) {
                var question = document.getElementById('question' + checkbox[i].value);
                modal1_content.innerHTML = modal1_content.innerHTML + '<hr>' + question.innerHTML;
                question_assignment.value = question_assignment.value + checkbox[i].value + ',';
            }
        }

        modal1.show();
    }
</script>
@stop