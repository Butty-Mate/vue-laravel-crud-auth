@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <h4>Edit Form</h4>
                    <form>
                        <div class="mb-3">
                            <label  class="form-label">Todo Title</label>
                            <input type="text" class="form-control" id="todoTitle" placeholder="Enter todo title">
                            <div class="mb-3">
                                <label  class="form-label">Todo Description</label>
                                <textarea class="form-control" id="description" rows="3" placeholder="Enter todo description"></textarea>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">Update Todo</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
