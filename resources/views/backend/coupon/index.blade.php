@extends('admin.main')
@section('content')
<div class="container-full">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="mr-auto">
                <h3 class="page-title">Coupons</h3>
                <div class="d-inline-block align-items-center">
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i
                                        class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Coupon List</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-8">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Coupon List</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="example1" class="table no-border">
                                <thead>
                                    <tr class="text-uppercase bg-lightest">
                                        <th style="min-width: 150px"><span class="text-white">Code</span></th>
                                        <th style="min-width: 100px"><span class="text-white">Discount</span></th>
                                        <th style="min-width: 120px"><span class="text-white">Expires At</span></th>
                                        <th style="min-width: 100px"><span class="text-white">Status</span></th>
                                        <th class="text-right" style="min-width: 150px"><span
                                                class="text-fade">Action</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($coupons as $coupon)
                                    <tr>
                                        <td class="pl-20 py-8">
                                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                                class="text-white font-weight-600 hover-primary mb-1 font-size-16">
                                                {{ $coupon->code }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="text-white font-weight-600 font-size-16">
                                                {{ $coupon->discount }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-fade font-weight-600 font-size-16">
                                                {{ $coupon->expires_at->format('M d, Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($coupon->expires_at < now()) <span
                                                class="badge badge-danger-light badge-lg">Expired</span>
                                                @elseif($coupon->is_active)
                                                <span class="badge badge-success-light badge-lg">Active</span>
                                                @else
                                                <span class="badge badge-danger-light badge-lg">Inactive</span>
                                                @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                                class="waves-effect waves-light btn btn-info btn-circle mx-5">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}"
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
                                        <td colspan="5" class="text-center py-4 text-fade">No coupons found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            @if($coupons->hasPages())
                            <div class="mt-3">
                                {{ $coupons->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
            <!-- /.col -->

            <div class="col-4">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add Coupon</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form method="POST" action="{{ route('admin.coupons.store') }}">
                            @csrf
                            <div class="form-group">
                                <h5>Coupon Code <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <input type="text" name="code" class="form-control" placeholder="e.g. SUMMER20"
                                        value="{{ old('code') }}" required>
                                    @error('code')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <h5>Discount (%) <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <input type="number" step="0.01" name="discount" class="form-control"
                                        value="{{ old('discount') }}" placeholder="e.g. 20" required>
                                    @error('discount')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <h5>Expiry Date <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <input type="date" name="expires_at" class="form-control"
                                        value="{{ old('expires_at') }}" required>
                                    @error('expires_at')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-xs-right mt-3">

                                <div class="text-xs-right">
                                    <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Add New Coupon"
                                        onclick="this.disabled=true;this.form.submit();">
                                </div>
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
@endsection