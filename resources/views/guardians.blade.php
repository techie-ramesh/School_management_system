<?php $page = 'guardians'; ?>
@extends('layout.mainlayout')
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
            <div class="mb-2">
                <h3 class="page-title mb-1">Guardians</h3>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Guardians</li>
                    </ol>
                </nav>
            </div>
            <!-- <div>
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_guardian">
                    <i class="ti ti-plus me-2"></i> Add Guardian
                </a>
            </div> -->
        </div>
        <!-- /Page Header -->

        <!-- Guardians List -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </th>
                                <th>Guardian ID</th>
                                <th>Name</th>
                                <th>Student</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($guardians as $guardian)
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td>
                                    <a href="#" class="link-primary" data-bs-toggle="modal"
                                        data-bs-target="#view_details">{{ $guardian->guardian_id }}</a>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="avatar avatar-md" data-bs-toggle="modal"
                                            data-bs-target="#view_details">
                                            <img src="{{ URL::asset('build/img/guardians/' . $guardian->photo) }}"
                                                class="img-fluid rounded-circle" alt="img">
                                        </a>
                                        <div class="ms-2">
                                            <p class="text-dark mb-0">
                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#view_details">{{ $guardian->name }}</a>
                                            </p>
                                            <span class="fs-12">Added on {{ $guardian->created_at->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ url('student-details/'.$guardian->student->id) }}" class="avatar avatar-md">
                                            <img src="{{ URL::asset('build/img/students/' . $guardian->student->photo) }}"
                                                class="img-fluid rounded-circle" alt="img">
                                        </a>
                                        <div class="ms-2">
                                            <p class="text-dark mb-0">
                                                <a href="{{ url('student-details/'.$guardian->student->id) }}">{{ $guardian->student->name }}</a>
                                            </p>
                                            <span class="fs-12">{{ $guardian->student->class }}, {{ $guardian->student->section }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $guardian->phone }}</td>
                                <td>{{ $guardian->email }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="dropdown">
                                            <a href="#"
                                                class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-14"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-right p-3">
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="#"
                                                        data-bs-toggle="modal" data-bs-target="#view_details"><i
                                                            class="ti ti-menu me-2"></i>View Guardian</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="#"
                                                        data-bs-toggle="modal" data-bs-target="#edit_guardian"><i
                                                            class="ti ti-edit-circle me-2"></i>Edit</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="#"
                                                        data-bs-toggle="modal" data-bs-target="#delete-modal"><i
                                                            class="ti ti-trash-x me-2"></i>Delete</a>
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
            </div>
        </div>
        <!-- /Guardians List -->

    </div>
</div>
<!-- /Page Wrapper -->

<!-- Add Guardian Modal -->
<!-- <div class="modal fade" id="add_guardian" tabindex="-1" aria-labelledby="addGuardianLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addGuardianLabel">Add Guardian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('guardians.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Guardian Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Student</label>
                        <select name="student_id" class="form-select">
                            <option value="">-- Select --</option>
                            @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div> -->
<!-- /Add Guardian Modal -->

@component('components.modal-popup')
@endcomponent

@endsection
