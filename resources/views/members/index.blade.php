@extends('layouts.app')
@include('partials.navbar')
@section('content')
<h1>{{$listName}}</h1>
<h3>{{$totalMembers}}</h3>
@foreach($member as $member)
<p>{{$member->name}}</p>
<p>{{$member->email}}</p>
<p>{{$member->phone}}</p>

@can('update', $member)
    <a href="{{route('members.edit',$member->id)}}">Edit</a>
@endcan

@can('create', Member::class)
    <a href="{{route('members.create')}}">Add Member</a>
@endcan
@can('delete', $member)
<form action="{{ route('members.destroy', $member->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>
</form>
@endcan

@endforeach
@endsection