@extends('admin.main')
@section('content')
<div class="container-full">
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="mr-auto">
                <h3 class="page-title">Shipping Districts</h3>
                <div class="d-inline-block align-items-center">
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i
                                        class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Districts</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-8">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">District List</h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table no-border">
                                <thead>
                                    <tr class="text-uppercase bg-lightest">
                                        <th style="min-width: 150px"><span class="text-white">Division</span></th>
                                        <th style="min-width: 150px"><span class="text-white">District Name</span></th>
                                        <th class="text-right" style="min-width: 150px"><span
                                                class="text-fade">Action</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($districts as $district)
                                    <tr>
                                        <td class="pl-20 py-8">
                                            <span class="badge badge-info-light badge-lg">{{ $district->division->name
                                                }}</span>
                                        </td>
                                        <td>
                                            <span class="text-white font-weight-600 font-size-16">{{ $district->name
                                                }}</span>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.shipping.districts.edit', $district->id) }}"
                                                class="waves-effect waves-light btn btn-info btn-circle mx-5">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <form
                                                action="{{ route('admin.shipping.districts.destroy', $district->id) }}"
                                                method="POST" class="d-inline delete-form m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    class="waves-effect waves-light btn btn-danger btn-circle mx-5 delete-btn">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-fade">No districts found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add District</h3>
                    </div>
                    <div class="box-body">
                        <form method="POST" action="{{ route('admin.shipping.districts.store') }}">
                            @csrf

                            <div class="form-group">
                                <h5>Select Division <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <select name="division_id" class="form-control" required>
                                        <option value="" disabled selected>Choose a Division</option>
                                        @foreach($divisions as $division)
                                        <option value="{{ $division->id }}" {{ old('division_id')==$division->id ?
                                            'selected' : '' }}>
                                            {{ $division->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('division_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <h5>District Name <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <input type="text" name="name" class="form-control"
                                        placeholder="e.g. Nasr City, Maadi" value="{{ old('name') }}" required>
                                    @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-xs-right">
                                <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Add New District"
                                    onclick="this.disabled=true;this.form.submit();">
                            </div>
                        </form>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection