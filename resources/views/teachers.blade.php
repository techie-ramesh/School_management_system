<?php $page = 'teachers'; ?>
@extends('layout.mainlayout')
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content content-two">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
            <div class="my-auto mb-2">
                <h3 class="mb-1">Teachers</h3>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="pe-1 mb-2">
                    <a href="{{ url('add-teacher') }}" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-square-rounded-plus me-2"></i>Add Teacher
                    </a>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <!-- Teachers List -->
        <div class="card">
            <div class="card-body">

                <!-- Teacher List -->
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox" id="select-all">
                                    </div>
                                </th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Date of Join</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teachers as $teacher)
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td><a href="{{ url('teacher-details', $teacher->id) }}" class="link-primary">{{ $teacher->teacher_id }}</a></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ url('teacher-details', $teacher->id) }}" class="avatar avatar-md">
                                            <img src="{{ URL::asset($teacher->image) }}" class="img-fluid rounded-circle" alt="img">
                                        </a>
                                        <div class="ms-2">
                                            <p class="text-dark mb-0"><a href="{{ url('teacher-details', $teacher->id) }}">{{ $teacher->name }}</a></p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $teacher->class }}</td>
                                <td>{{ $teacher->subject }}</td>
                                <td>{{ $teacher->email }}</td>
                                <td>{{ $teacher->phone }}</td>
                                <td>{{ \Carbon\Carbon::parse($teacher->date_of_join)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $teacher->status == 'Active' ? 'badge-soft-success' : 'badge-soft-danger' }} d-inline-flex align-items-center">
                                        <i class="ti ti-circle-filled fs-5 me-1"></i>{{ $teacher->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-end">
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0" data-bs-toggle="dropdown">
                                                <i class="ti ti-dots-vertical fs-14"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="{{ url('teacher-details', $teacher->id) }}"><i class="ti ti-menu me-2"></i>View Teacher</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="{{ url('edit-teacher', $teacher->id) }}"><i class="ti ti-edit-circle me-2"></i>Edit</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#login_detail"><i class="ti ti-lock me-2"></i>Login Details</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="javascript:void(0);"><i class="ti ti-toggle-right me-2"></i>Disable</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="#" data-bs-toggle="modal" data-bs-target="#delete-modal"><i class="ti ti-trash-x me-2"></i>Delete</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /Teacher List -->

            </div>
        </div>
        <!-- /Teachers List -->

    </div>
</div>
<!-- /Page Wrapper -->

@component('components.modal-popup') @endcomponent

@endsection
