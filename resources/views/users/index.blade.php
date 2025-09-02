@extends("layouts.master")
@section("content")
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="d-flex justify-content-center">
            <h1>User's List</h1>
        </div>        
        <div class="col-12">
            <div class="d-flex w-100 justify-content-center pb-2">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                    <th>
                        #
                    </th>
                    <th>
                        Name
                    </th>
                    <th>
                        Email
                    </th>                   
                    <th>
                        Actions
                    </th>
                </thead>
                <tbody>
                    @foreach ($users as $index=>$user)
                  <tr><td>
                            {{{$index +1}}}
                        </td>
                        <td>
                            {{$user['name']}}
                        </td>
                        <td>
                            {{$user['email']}}
                        </td>
                                               
                        <td class="d-flex float-left">
                            @if (auth()->user()->role == 'admin')
                                <form action="{{route('users.destroy',$user['id'])}}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method("DELETE")
                                    <button class="btn btn-danger mx-1 ">Delete</button>
                                </form>   
                            @endif                                                                                   
                            <a class="btn btn-primary mx-1" href="{{route("users.edit",$user['id'])}}">Edit</a>
                        </td>
                  </tr>                        
                    @endforeach                        
                </tbody>
              </table>
            </div>
        </div>
    </div>
</div>
@endsection