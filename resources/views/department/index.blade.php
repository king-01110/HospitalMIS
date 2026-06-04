@extends('layouts.master')

@section('title','Department List')
@section('tit',' / Department / List')

@section('content')

    <div class="row gx-3">
        <div class="col-xxl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="table-outer border-1 border-info">
                            <table class="table align-middle table-hover m-0 border-1 border-info">
                                <thead>
                                <tr>
                                    <th>serial</th>
                                    <th>Name</th>
                                    <th>Descriptions</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($departments as $department)
                                    <tr class="align-bottom">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $department->name }}</td>
                                        <td>{{ $department->description }}</td>
                                        <td>
                                            <a onclick="showEditModal({{ $department->id }})" type="button" class="btn btn-outline-success bi bi-pencil" data-bs-toggle="modal" data-bs-target="#staticBackdrop"></a>

                                            <a  class="show-btn btn btn-outline-warning bi bi-tv" data-toggle="modal" data-target="#showModal{{ $department->id }}"   title="Show"></a>
                                            <button onclick="showDeleteModal({{ $department->id }})" class="delete-btn btn btn-outline-danger bi bi-trash" data-toggle="modal" id="deleteModal" title="Delete"></button>
                                        </td>
                                    </tr>
                                        <div class="modal fade" id="deleteModal" aria-hidden="true"
                                             aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalToggleLabel">
                                                            Confirm Delete
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body bg-danger">
                                                        Are sure to Delete Department ?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal" aria-label="Close"> Cancel</button>
                                                            <form id="deleteForm" action="" method="post" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Confirm</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                     tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">
                                    Department Edit
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="post" action="{{ route('department.update', $department->id) }}" class="form-group">
                                    @csrf
                                    @method('Patch')
                                    <div class="col-xxl-12 col-lg-12 col-sm-12 col-12">
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="input-group">
                                                    <span class="input-group-text">Name</span>
                                                    <input type="text" class="@error('name') is-invalid @enderror form-control" name="name" value="{{old( 'department',$department->name)  }}">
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
                                                        <span class="input-group-text">Descriptions</span>
                                                        <textarea rows="4" class="@error('description') is-invalid @enderror form-control no-resize" name="description">{{ $department->description }}</textarea>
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
                                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Close"> Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>

        function showDeleteModal(departmentId) {
            var deleteForm = document.getElementById('deleteForm');
            deleteForm.action = '/department/' + departmentId;
            $('#deleteModal').modal('show');
        }

        function showEditModal(departmentId) {
            $.get('/department/' + departmentId + '/edit', function(data) {
                $('#editModal .modal-body').html(data);
                $('#editModal').modal('show');
            });
        }
        /*$(document).ready(function () {
            $('.edit-btn').on('click', function () {
                var target = $(this).attr('data-target');
                $(target).modal('show');
            });

            $('.show-btn').on('click', function () {
                var target = $(this).attr('data-target');
                $(target).modal('show');
            });

            $('.delete-btn').on('click', function () {
                var target = $(this).attr('data-target');
                $(target).modal('show');
            });
        });*/
    </script>
@endsection

