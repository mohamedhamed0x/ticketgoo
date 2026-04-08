@extends('dashboard.master.app')
@section('title'){!! __('Comments') !!}@endsection
@section('content')
<div class="content-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4>{{ $news->title }}</h4>
                    <table class="table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Comment') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($comments as $comment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $comment->name }}</td>
                                <td>{{ $comment->comment }}</td>
                                <td>{{ $comment->status }}</td>
                                <td>
                                    <form method="POST" action="{{ route('dashboard.comments.approve', $comment) }}" style="display:inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-success btn-sm">{{ __('Accept') }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('dashboard.comments.reject', $comment) }}" style="display:inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-danger btn-sm">{{ __('Reject') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $comments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
