@extends('admin.main')
@section('content')
<div class="container-full">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="mr-auto">
                <h3 class="page-title">Edit State</h3>
                <div class="d-inline-block align-items-center">
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i
                                        class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item" aria-current="page">States</li>
                            <li class="breadcrumb-item active" aria-current="page">Edit {{ $state->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Update State Details</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form method="POST" action="{{ route('admin.shipping.states.update', $state->id) }}">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <h5>Select Division <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <select name="division_id" id="division_id" class="form-control" required>
                                        <option value="" disabled>Choose a Division</option>
                                        @foreach($divisions as $division)
                                        <option value="{{ $division->id }}" {{ old('division_id', $state->
                                            district->division_id) == $division->id ? 'selected' : '' }}>
                                            {{ $division->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <h5>Select District <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <select name="district_id" id="district_id" class="form-control" required>
                                        <option value="" disabled>Choose a District</option>
                                        @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id', $state->district_id)
                                            == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('district_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <h5>State / Neighborhood Name <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $state->name) }}" required>
                                    @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.shipping.states.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary"
                                    onclick="this.disabled=true;this.form.submit();">
                                    <i class="fa fa-save mr-1"></i> Save Changes
                                </button>
                            </div>

                        </form>
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const divisionSelect = document.getElementById('division_id');
        const districtSelect = document.getElementById('district_id');
        const allDistricts = @json($districts);

        divisionSelect.addEventListener('change', function () {
            const selectedDivision = this.value;

            districtSelect.innerHTML = '<option value="" disabled selected>Choose a District</option>';

            allDistricts.forEach(district => {
                if (district.division_id == selectedDivision) {
                    const opt = document.createElement('option');
                    opt.value = district.id;
                    opt.textContent = district.name;
                    districtSelect.appendChild(opt);
                }
            });
        });
    });
</script>
@endsection