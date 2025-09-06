@extends('layouts/main_layout')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h3>TODO LIST</h3>
            <hr>
            <div class="my-2">
                <a href="{{route('home')}}" class="btn btn-primary">Início</a>
                <a href="{{route('new_task')}}" class="btn btn-primary">Nova tarefa</a>
                <a href="{{route('list_invisibles')}}" class="btn btn-primary">Listar tarefas invisiveis</a>
            </div>
            <hr>
            @if ($tasks->count()==0)
                <p>Não existem tarefas por fazer</p>
            @else
                <table style="width: 70%" class="table table_striped">
                    <thead class="thead thead_dark">
                        <tr>
                            <th>Tarefas</th>
                            <th>Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td>{{$task->task}}</td>
                                <td>
                                    @if (empty($task->done))
                                        <a class="btn btn-primary btn-sm" href="{{route('task_done', ['id' => $task->id])}}"><abbr title="Marcar como feito">✔️</abbr></a>
                                    @else
                                        <a class="btn btn-success btn-sm" href="{{route('task_undone', ['id' => $task->id])}}"><abbr title="Marcar como não feito">❌</abbr></a>
                                    @endif

                                    <a class="btn btn-primary btn-sm" href="{{route('edit_task', ['id' => $task->id])}}"><abbr title="Editar tarefa">✏️</abbr></a>

                                    @if ($task->visible == 1)
                                        <a class="btn btn-primary btn-sm" href="{{route('task_invisible', ['id' => $task->id])}}"><abbr title="Ocultar">👁️</abbr></a>
                                    @else
                                        <a class="btn btn-success btn-sm" href="{{route('task_visible', ['id' => $task->id])}}"><abbr title="Ver">👁️</abbr></a>
                                    @endif

                                    <a class="btn btn-primary btn-sm" href="{{route('delete_task', ['id' => $task->id])}}"><abbr title="Apagar tarefa">🗑️</abbr></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div>
                    <p>Total: <strong>{{$tasks->count()}}</strong></p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection