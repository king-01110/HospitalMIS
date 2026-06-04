@extends('layouts.master')
@section('title','Department Add')
@section('tit','Department / Add')

@section('content')

                <form method="post" action="/department" class="form-group  needs-validation">

                    @csrf

                    <div class="col-xxl-12 col-lg-12 col-sm-12 col-12">
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="input-group">
                                    <span class="input-group-text border-1 border-info">Name</span>
                                    <input type="text" value="{{old('name')}}" id="validationCustom01" class="border-1 border-info @error('name') is-invalid @enderror form-control col-md-6" name="name" placeholder="Enter Department Name" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>
                                @error('name')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <div class="col-xxl-12 col-lg-12 col-sm-12 col-12">
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="input-group">
                                    <span class="input-group-text border-1 border-info">Descriptions</span>
                                    <textarea class="border-1 border-info @error('description') is-invalid @enderror form-control" value="{{old('description')}}" placeholder="Enter Descriptions" name="description" aria-label="With textarea"></textarea>
                                </div>
                                @error('description')
                                <div class="alert alert-danger"> {{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <div class="col-xxl-12 col-lg-12 col-sm-12 col-12 mt-2">
                    <button type="submit" class="btn btn-outline-primary">Submit</button>
                    <button type="reset" class="btn btn-outline-danger">Cancel</button>
                    </div>
                </form>
@endsection
