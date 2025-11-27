@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">

                    <form method="POST" action="{{ route('todo.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="todoTitle">Todo Title</label>
                            <input
                                type="text"
                                class="form-control"
                                id="todoTitle"
                                name="title"
                                placeholder="Enter todo title"
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description">Todo Description</label>
                            <textarea
                                class="form-control"
                                id="description"
                                name="description"
                                rows="3"
                                placeholder="Enter todo description"
                                required
                            ></textarea>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Create Todo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
