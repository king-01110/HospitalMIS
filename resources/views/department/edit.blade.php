@extends('layouts.master')

@section('title','Department Edit')
@section('tit','Department / Edit')

@section('content')


    <form method="post" action="{{ route('department.update', $department->id) }}" class="form-group">
        @csrf
        @method('Patch')
        <div class="col-xxl-12 col-lg-12 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-info">Name</span>
                        <input type="text" class="border-1 border-info @error('name') is-invalid @enderror form-control" name="name" value="{{old( 'department',$department->name)  }}">
                        @error('name')
                        <div class="alert alert-danger">
                            {{$message}}
                        </div>
                        @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-12 col-lg-12 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-info">Descriptions</span>
                        <textarea rows="4" class=" border-1 border-info @error('description') is-invalid @enderror form-control no-resize" name="description">{{ $department->description }}</textarea>
                        @error('name')
                        <div class="alert alert-danger">
                            {{$message}}
                        </div>
                        @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-12 col-lg-12 col-sm-12 col-12 mt-2">
            <button type="submit" class="btn btn-outline-primary">Update</button>
            <button type="reset" class="btn btn-outline-danger">Cancel</button>
        </div>
        </div>
        </div>
    </form>

@endsection
