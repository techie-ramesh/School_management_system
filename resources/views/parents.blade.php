<?php $page = 'parents'; ?>
@extends('layout.mainlayout')
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">
  <div class="content">

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
      <div class="my-auto mb-2">
        <h3 class="page-title mb-1">Parents</h3>
        <nav>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{url('index')}}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Parents</li>
          </ol>
        </nav>
      </div>

      <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
        <!-- Export -->
        <div class="pe-1 mb-2">
          <a data-bs-toggle="dropdown" role="button" aria-expanded="false">
            <i class="ti ti-file-export me-2"></i> Export
          </a>
          <ul class="dropdown-menu dropdown-menu-end p-3">
            <li><a href="#" class="dropdown-item">PDF</a></li>
            <li><a href="#" class="dropdown-item">Excel</a></li>
            <li><a href="#" class="dropdown-item">CSV</a></li>
          </ul>
        </div>
        <!-- /Export -->

        <!-- Add Parent -->
        <!-- <div class="pe-1 mb-2">
          <a href="#" class="btn btn-primary d-flex align-items-center"
             data-bs-toggle="modal" data-bs-target="#add_parent">
            <i class="ti ti-square-rounded-plus me-2"></i>Add Parent
          </a>
        </div> -->
        <!-- /Add Parent -->
      </div>
    </div>
    <!-- /Page Header -->

    <!-- Parents List -->
    <div class="row">
      <div class="col-md-12">
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>
                  <div class="form-check form-check-md">
                    <input class="form-check-input" type="checkbox" id="select-all">
                  </div>
                </th>
                <th>Parent ID</th>
                <th>Parent</th>
                <th>Child</th>
                <th>Phone</th>
                <th>Email</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Sample Data -->
              <tr>
                <td><input type="checkbox"></td>
                <td>P124556</td>
                <td>Thomas</td>
                <td>Janet (III, A)</td>
                <td>+1 65738 58937</td>
                <td>thomas@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124555</td>
                <td>Marquita</td>
                <td>Joann (IV, B)</td>
                <td>+1 47958 41398</td>
                <td>marquita@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124554</td>
                <td>Johnson</td>
                <td>Kathleen (III, A)</td>
                <td>+1 78688 17496</td>
                <td>johnson@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124553</td>
                <td>Claudia</td>
                <td>Gifford (I, B)</td>
                <td>+1 72323 05904</td>
                <td>claudia@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124552</td>
                <td>Arthur</td>
                <td>Lisa (II, B)</td>
                <td>+1 74820 48201</td>
                <td>arthur@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124551</td>
                <td>Colleen</td>
                <td>Ralph (III, B)</td>
                <td>+1 46169 47202</td>
                <td>colleen@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124550</td>
                <td>Robert</td>
                <td>Julie (V, A)</td>
                <td>+1 44990 27830</td>
                <td>robert@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124549</td>
                <td>Jessie</td>
                <td>Janet (III, A)</td>
                <td>+1 84634 04823</td>
                <td>jessie@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124548</td>
                <td>Michael</td>
                <td>Susan (VIII, B)</td>
                <td>+1 91038 68460</td>
                <td>michael@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <tr>
                <td><input type="checkbox"></td>
                <td>P124547</td>
                <td>Mary</td>
                <td>Richard (VII, B)</td>
                <td>+1 35835 71839</td>
                <td>mary@example.com</td>
                <td class="text-end">...</td>
              </tr>
              <!-- /Sample Data -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!-- /Parents List -->

  </div>
</div>
<!-- /Page Wrapper -->

<!-- Add Parent Modal -->
<div class="modal fade" id="add_parent" tabindex="-1" aria-labelledby="addParentLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Parent</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <!-- Image Upload -->
          <div class="mb-3 text-center">
            <label class="form-label d-block">Upload Image</label>
            <div class="d-flex justify-content-center mb-2">
              <img id="previewImg" src="{{ URL::asset('build/img/parents/default.jpg') }}"
                   class="rounded-circle" width="100" height="100" alt="preview">
            </div>
            <input type="file" class="form-control" id="parentImage" onchange="previewFile(this);">
            <div class="mt-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" onclick="removeFile();">Remove</button>
              <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('parentImage').click();">Upload</button>
            </div>
          </div>

          <!-- Name -->
          <div class="mb-3">
            <label class="form-label">Parent Name</label>
            <input type="text" class="form-control" placeholder="Enter parent name">
          </div>

          <!-- Phone -->
          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" class="form-control" placeholder="+1 000 000 0000">
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">E-mail Address</label>
            <input type="email" class="form-control" placeholder="parent@example.com">
          </div>

          <!-- Child -->
          <div class="mb-3">
            <label class="form-label">Child</label>
            <select class="form-select">
              <option selected disabled>Select Child</option>
              <option>Janet (III, A)</option>
              <option>Joann (IV, B)</option>
              <option>Kathleen (III, A)</option>
              <option>Gifford (I, B)</option>
              <option>Lisa (II, B)</option>
              <option>Ralph (III, B)</option>
              <option>Julie (V, A)</option>
              <option>Janet (III, A)</option>
              <option>Susan (VIII, B)</option>
              <option>Richard (VII, B)</option>
            </select>
          </div>

          <!-- Buttons -->
          <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Add Parent</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- /Add Parent Modal -->

@component('components.modal-popup')
@endcomponent

@endsection

@push('scripts')
<script>
  function previewFile(input) {
    const file = input.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById("previewImg").src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  }
  function removeFile() {
    document.getElementById("previewImg").src = "{{ URL::asset('build/img/parents/default.jpg') }}";
    document.getElementById("parentImage").value = "";
  }
</script>
@endpush
