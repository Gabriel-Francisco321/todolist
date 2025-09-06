@extends('layouts/main_layout')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h3>TODO LIST</h3>
            <hr>
            <h3 class="text-center md-5">EDIT TASK</h3>

            <form action="{{route('edit_task_submit')}}" method="post">
                @csrf

                <input type="hidden" name="id" value="{{$task->id}}">

                <div class="row">
                    <div class="col-sm-4 offset-sm-4">
                        <div class="form-group">
                            <label for="edit_task">Nova tarefa:</label>
                            <input type="text" value="{{$task->task}}" name="edit_task" id="edit_task" class="form-control">
                        </div>
<br>
                        <div class="form-group">
                            <a href="{{route('home')}}" class="btn btn-secondary">Cancelar</a>
                            <input type="submit" value="Editar" class="btn btn-primary">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection