<?php $page = 'students'; ?>
@extends('layout.mainlayout')
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content content-two">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
            <div class="my-auto mb-2">
                <h3 class="mb-1">Students</h3>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="pe-1 mb-2">
                    <a href="{{ url('add-student') }}" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-square-rounded-plus me-2"></i>Add Student
                    </a>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <!-- Students List -->
        <div class="card">
            <div class="card-body">

                <!-- Student List -->
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </th>
                                <th>Admission No</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th>Joining Date</th>
                                <th>Date of Birth</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- === Your student rows go here (all 4 parts combined) === --}}
                            {{-- Example Row --}}
                            <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td><a href="{{ url('student-details') }}" class="link-primary">AD9892424</a></td>
                                <td>35001</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ url('student-details') }}" class="avatar avatar-md">
                                            <img src="{{ URL::asset('build/img/students/student-10.jpg') }}"
                                                 class="img-fluid rounded-circle" alt="img">
                                        </a>
                                        <div class="ms-2">
                                            <p class="mb-0 text-dark">
                                                <a href="{{ url('student-details') }}">Richard</a>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td>VII</td>
                                <td>B</td>
                                <td>Male</td>
                                <td>
                                    <span class="badge badge-soft-success d-inline-flex align-items-center">
                                        <i class="ti ti-circle-filled fs-5 me-1"></i>Active
                                    </span>
                                </td>
                                <td>22 Dec 2024</td>
                                <td>06 Oct 2011</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-end">
                                        <a href="#" class="btn btn-outline-light bg-white btn-icon rounded-circle me-2">
                                            <i class="ti ti-brand-hipchat"></i>
                                        </a>
                                        <a href="#" class="btn btn-outline-light bg-white btn-icon rounded-circle me-2">
                                            <i class="ti ti-phone"></i>
                                        </a>
                                        <a href="#" class="btn btn-outline-light bg-white btn-icon rounded-circle me-3">
                                            <i class="ti ti-mail"></i>
                                        </a>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
                                           class="btn btn-light fs-12 fw-semibold me-3">
                                           Collect Fees
                                        </a>
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-white btn-icon btn-sm rounded-circle"
                                               data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-14"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="{{ url('student-details') }}">
                                                       <i class="ti ti-menu me-2"></i>View Student
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="{{ url('edit-student') }}">
                                                       <i class="ti ti-edit-circle me-2"></i>Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="javascript:void(0);" data-bs-toggle="modal"
                                                       data-bs-target="#login_detail">
                                                       <i class="ti ti-lock me-2"></i>Login Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="javascript:void(0);">
                                                       <i class="ti ti-toggle-right me-2"></i>Disable
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="{{ url('student-promotion') }}">
                                                       <i class="ti ti-arrow-ramp-right-2 me-2"></i>Promote Student
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="#" data-bs-toggle="modal"
                                                       data-bs-target="#delete-modal">
                                                       <i class="ti ti-trash-x me-2"></i>Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
							<tr>
								<td>
									<div class="form-check form-check-md">
										<input class="form-check-input" type="checkbox">
									</div>
								</td>
								<td><a href="{{url('student-details')}}" class="link-primary">AD9892433</a></td>
								<td>35013</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="{{url('student-details')}}" class="avatar avatar-md"><img
												src="{{URL::asset('build/img/students/student-02.jpg')}}"
												class="img-fluid rounded-circle" alt="img"></a>
										<div class="ms-2">
											<p class="mb-0" class="text-dark"><a
													href="{{url('staff-details')}}">Joann</a></p>
										</div>
									</div>
								</td>
								<td>IV</td>
								<td>B</td>
								<td>Male</td>
								<td>
									<span class="badge badge-soft-success d-inline-flex align-items-center"><i
											class="ti ti-circle-filled fs-5 me-1"></i>Active</span>
								</td>
								<td>18 Mar 2024</td>
								<td>19 Aug 2014</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-brand-hipchat"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-phone"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle p-0 me-3"><i
												class="ti ti-mail"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
											class="btn btn-light fs-12 fw-semibold me-3">Collect Fees</a>
										<div class="dropdown">
											<a href="#"
												class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
												data-bs-toggle="dropdown" aria-expanded="false">
												<i class="ti ti-dots-vertical fs-14"></i>
											</a>
											<ul class="dropdown-menu dropdown-menu-right p-3">
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-details')}}"><i
															class="ti ti-menu me-2"></i>View Student</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('edit-student')}}"><i
															class="ti ti-edit-circle me-2"></i>Edit</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);" data-bs-toggle="modal"
														data-bs-target="#login_detail"><i
															class="ti ti-lock me-2"></i>Login Details</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);"><i
															class="ti ti-toggle-right me-2"></i>Disable</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-promotion')}}"><i
															class="ti ti-arrow-ramp-right-2 me-2"></i>Promote
														Student</a>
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
							<tr>
								<td>
									<div class="form-check form-check-md">
										<input class="form-check-input" type="checkbox">
									</div>
								</td>
								<td><a href="{{url('student-details')}}" class="link-primary">AD9892432</a></td>
								<td>35011</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="{{url('student-details')}}" class="avatar avatar-md"><img
												src="{{URL::asset('build/img/students/student-03.jpg')}}"
												class="img-fluid rounded-circle" alt="img"></a>
										<div class="ms-2">
											<p class="mb-0" class="text-dark"><a
													href="{{url('student-details')}}">Kathleen</a></p>
										</div>
									</div>
								</td>
								<td>II</td>
								<td>A</td>
								<td>Female</td>
								<td>
									<span class="badge badge-soft-success d-inline-flex align-items-center"><i
											class="ti ti-circle-filled fs-5 me-1"></i>Active</span>
								</td>
								<td>14 Mar 2024</td>
								<td>05 Dec 2017</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-brand-hipchat"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-phone"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle p-0 me-3"><i
												class="ti ti-mail"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
											class="btn btn-light fs-12 fw-semibold me-3">Collect Fees</a>
										<div class="dropdown">
											<a href="#"
												class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
												data-bs-toggle="dropdown" aria-expanded="false">
												<i class="ti ti-dots-vertical fs-14"></i>
											</a>
											<ul class="dropdown-menu dropdown-menu-right p-3">
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-details')}}"><i
															class="ti ti-menu me-2"></i>View Student</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('edit-student')}}"><i
															class="ti ti-edit-circle me-2"></i>Edit</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);" data-bs-toggle="modal"
														data-bs-target="#login_detail"><i
															class="ti ti-lock me-2"></i>Login Details</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);"><i
															class="ti ti-toggle-right me-2"></i>Disable</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-promotion')}}"><i
															class="ti ti-arrow-ramp-right-2 me-2"></i>Promote
														Student</a>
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
							<tr>
								<td>
									<div class="form-check form-check-md">
										<input class="form-check-input" type="checkbox">
									</div>
								</td>
								<td><a href="{{url('student-details')}}" class="link-primary">AD9892431</a></td>
								<td>35010</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="{{url('student-details')}}" class="avatar avatar-md"><img
												src="{{URL::asset('build/img/students/student-04.jpg')}}"
												class="img-fluid rounded-circle" alt="img"></a>
										<div class="ms-2">
											<p class="mb-0" class="text-dark"><a
													href="{{url('student-details')}}">Gifford</a></p>
										</div>
									</div>
								</td>
								<td>I</td>
								<td>B</td>
								<td>Male</td>
								<td>
									<span class="badge badge-soft-success d-inline-flex align-items-center"><i
											class="ti ti-circle-filled fs-5 me-1"></i>Active</span>
								</td>
								<td>27 Feb 2024</td>
								<td>22 Mar 2018</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-brand-hipchat"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-phone"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle p-0 me-3"><i
												class="ti ti-mail"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
											class="btn btn-light fs-12 fw-semibold me-3">Collect Fees</a>
										<div class="dropdown">
											<a href="#"
												class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
												data-bs-toggle="dropdown" aria-expanded="false">
												<i class="ti ti-dots-vertical fs-14"></i>
											</a>
											<ul class="dropdown-menu dropdown-menu-right p-3">
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-details')}}"><i
															class="ti ti-menu me-2"></i>View Student</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('edit-student')}}"><i
															class="ti ti-edit-circle me-2"></i>Edit</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);" data-bs-toggle="modal"
														data-bs-target="#login_detail"><i
															class="ti ti-lock me-2"></i>Login Details</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);"><i
															class="ti ti-toggle-right me-2"></i>Disable</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-promotion')}}"><i
															class="ti ti-arrow-ramp-right-2 me-2"></i>Promote
														Student</a>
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
							  <tr>
                                <td>
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>
                                <td><a href="{{ url('student-details') }}" class="link-primary">AD9892424</a></td>
                                <td>35001</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ url('student-details') }}" class="avatar avatar-md">
                                            <img src="{{ URL::asset('build/img/students/student-10.jpg') }}"
                                                 class="img-fluid rounded-circle" alt="img">
                                        </a>
                                        <div class="ms-2">
                                            <p class="mb-0 text-dark">
                                                <a href="{{ url('student-details') }}">Richard</a>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td>VII</td>
                                <td>B</td>
                                <td>Male</td>
                                <td>
                                    <span class="badge badge-soft-success d-inline-flex align-items-center">
                                        <i class="ti ti-circle-filled fs-5 me-1"></i>Active
                                    </span>
                                </td>
                                <td>22 Dec 2024</td>
                                <td>06 Oct 2011</td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-end">
                                        <a href="#" class="btn btn-outline-light bg-white btn-icon rounded-circle me-2">
                                            <i class="ti ti-brand-hipchat"></i>
                                        </a>
                                        <a href="#" class="btn btn-outline-light bg-white btn-icon rounded-circle me-2">
                                            <i class="ti ti-phone"></i>
                                        </a>
                                        <a href="#" class="btn btn-outline-light bg-white btn-icon rounded-circle me-3">
                                            <i class="ti ti-mail"></i>
                                        </a>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
                                           class="btn btn-light fs-12 fw-semibold me-3">
                                           Collect Fees
                                        </a>
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-white btn-icon btn-sm rounded-circle"
                                               data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-14"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="{{ url('student-details') }}">
                                                       <i class="ti ti-menu me-2"></i>View Student
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="{{ url('edit-student') }}">
                                                       <i class="ti ti-edit-circle me-2"></i>Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="javascript:void(0);" data-bs-toggle="modal"
                                                       data-bs-target="#login_detail">
                                                       <i class="ti ti-lock me-2"></i>Login Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1" href="javascript:void(0);">
                                                       <i class="ti ti-toggle-right me-2"></i>Disable
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="{{ url('student-promotion') }}">
                                                       <i class="ti ti-arrow-ramp-right-2 me-2"></i>Promote Student
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item rounded-1"
                                                       href="#" data-bs-toggle="modal"
                                                       data-bs-target="#delete-modal">
                                                       <i class="ti ti-trash-x me-2"></i>Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
							<tr>
								<td>
									<div class="form-check form-check-md">
										<input class="form-check-input" type="checkbox">
									</div>
								</td>
								<td><a href="{{url('student-details')}}" class="link-primary">AD9892433</a></td>
								<td>35013</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="{{url('student-details')}}" class="avatar avatar-md"><img
												src="{{URL::asset('build/img/students/student-02.jpg')}}"
												class="img-fluid rounded-circle" alt="img"></a>
										<div class="ms-2">
											<p class="mb-0" class="text-dark"><a
													href="{{url('staff-details')}}">Joann</a></p>
										</div>
									</div>
								</td>
								<td>IV</td>
								<td>B</td>
								<td>Male</td>
								<td>
									<span class="badge badge-soft-success d-inline-flex align-items-center"><i
											class="ti ti-circle-filled fs-5 me-1"></i>Active</span>
								</td>
								<td>18 Mar 2024</td>
								<td>19 Aug 2014</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-brand-hipchat"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-phone"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle p-0 me-3"><i
												class="ti ti-mail"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
											class="btn btn-light fs-12 fw-semibold me-3">Collect Fees</a>
										<div class="dropdown">
											<a href="#"
												class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
												data-bs-toggle="dropdown" aria-expanded="false">
												<i class="ti ti-dots-vertical fs-14"></i>
											</a>
											<ul class="dropdown-menu dropdown-menu-right p-3">
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-details')}}"><i
															class="ti ti-menu me-2"></i>View Student</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('edit-student')}}"><i
															class="ti ti-edit-circle me-2"></i>Edit</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);" data-bs-toggle="modal"
														data-bs-target="#login_detail"><i
															class="ti ti-lock me-2"></i>Login Details</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);"><i
															class="ti ti-toggle-right me-2"></i>Disable</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-promotion')}}"><i
															class="ti ti-arrow-ramp-right-2 me-2"></i>Promote
														Student</a>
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
							<tr>
								<td>
									<div class="form-check form-check-md">
										<input class="form-check-input" type="checkbox">
									</div>
								</td>
								<td><a href="{{url('student-details')}}" class="link-primary">AD9892432</a></td>
								<td>35011</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="{{url('student-details')}}" class="avatar avatar-md"><img
												src="{{URL::asset('build/img/students/student-03.jpg')}}"
												class="img-fluid rounded-circle" alt="img"></a>
										<div class="ms-2">
											<p class="mb-0" class="text-dark"><a
													href="{{url('student-details')}}">Kathleen</a></p>
										</div>
									</div>
								</td>
								<td>II</td>
								<td>A</td>
								<td>Female</td>
								<td>
									<span class="badge badge-soft-success d-inline-flex align-items-center"><i
											class="ti ti-circle-filled fs-5 me-1"></i>Active</span>
								</td>
								<td>14 Mar 2024</td>
								<td>05 Dec 2017</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-brand-hipchat"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-phone"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle p-0 me-3"><i
												class="ti ti-mail"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
											class="btn btn-light fs-12 fw-semibold me-3">Collect Fees</a>
										<div class="dropdown">
											<a href="#"
												class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
												data-bs-toggle="dropdown" aria-expanded="false">
												<i class="ti ti-dots-vertical fs-14"></i>
											</a>
											<ul class="dropdown-menu dropdown-menu-right p-3">
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-details')}}"><i
															class="ti ti-menu me-2"></i>View Student</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('edit-student')}}"><i
															class="ti ti-edit-circle me-2"></i>Edit</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);" data-bs-toggle="modal"
														data-bs-target="#login_detail"><i
															class="ti ti-lock me-2"></i>Login Details</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);"><i
															class="ti ti-toggle-right me-2"></i>Disable</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-promotion')}}"><i
															class="ti ti-arrow-ramp-right-2 me-2"></i>Promote
														Student</a>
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
							<tr>
								<td>
									<div class="form-check form-check-md">
										<input class="form-check-input" type="checkbox">
									</div>
								</td>
								<td><a href="{{url('student-details')}}" class="link-primary">AD9892431</a></td>
								<td>35010</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="{{url('student-details')}}" class="avatar avatar-md"><img
												src="{{URL::asset('build/img/students/student-04.jpg')}}"
												class="img-fluid rounded-circle" alt="img"></a>
										<div class="ms-2">
											<p class="mb-0" class="text-dark"><a
													href="{{url('student-details')}}">Gifford</a></p>
										</div>
									</div>
								</td>
								<td>I</td>
								<td>B</td>
								<td>Male</td>
								<td>
									<span class="badge badge-soft-success d-inline-flex align-items-center"><i
											class="ti ti-circle-filled fs-5 me-1"></i>Active</span>
								</td>
								<td>27 Feb 2024</td>
								<td>22 Mar 2018</td>
								<td>
									<div class="d-flex align-items-center">
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-brand-hipchat"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle  p-0 me-2"><i
												class="ti ti-phone"></i></a>
										<a href="#"
											class="btn btn-outline-light bg-white btn-icon d-flex align-items-center justify-content-center rounded-circle p-0 me-3"><i
												class="ti ti-mail"></i></a>
										<a href="#" data-bs-toggle="modal" data-bs-target="#add_fees_collect"
											class="btn btn-light fs-12 fw-semibold me-3">Collect Fees</a>
										<div class="dropdown">
											<a href="#"
												class="btn btn-white btn-icon btn-sm d-flex align-items-center justify-content-center rounded-circle p-0"
												data-bs-toggle="dropdown" aria-expanded="false">
												<i class="ti ti-dots-vertical fs-14"></i>
											</a>
											<ul class="dropdown-menu dropdown-menu-right p-3">
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-details')}}"><i
															class="ti ti-menu me-2"></i>View Student</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('edit-student')}}"><i
															class="ti ti-edit-circle me-2"></i>Edit</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);" data-bs-toggle="modal"
														data-bs-target="#login_detail"><i
															class="ti ti-lock me-2"></i>Login Details</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="javascript:void(0);"><i
															class="ti ti-toggle-right me-2"></i>Disable</a>
												</li>
												<li>
													<a class="dropdown-item rounded-1"
														href="{{url('student-promotion')}}"><i
															class="ti ti-arrow-ramp-right-2 me-2"></i>Promote
														Student</a>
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
                            {{-- === End Example Row === --}}
                        </tbody>
                    </table>
                </div>
                <!-- /Student List -->

            </div>
        </div>
        <!-- /Students List -->

    </div>
</div>
<!-- /Page Wrapper -->

@component('components.modal-popup')
@endcomponent
@endsection
