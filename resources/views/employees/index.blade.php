@extends("layouts.master")
@section("content")
<div class="container mt-5">
    
    <div class="row justify-content-center">
        <div class="d-flex justify-content-center">
            <h1>Employees List</h1>
        </div>
        <div class="pl-0">
            <div class="d-flex w-100 justify-content-center pb-2">
                <a href="{{route('employees.create')}}" class="btn btn-primary" style="width: 25%">Add</a>
               </div>
        </div>       
        <div class="col-12">
            <div class="card card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                    <th>
                        #
                    </th>
                    <th>
                        Name
                    </th>
                    <th>
                        Manager_Name
                    </th>                    
                        Actions
                    </th>                
                </thead>
                <tbody>
                    @foreach ($employees as $index=>$crs)
                  <tr><td>
                            {{{$index +1}}}
                        </td>
                        <td>
                            {{$crs['name']}}
                        </td>
                        <td>
                            {{$crs->manager_id == $crs->id ? '' : $crs->manager->name}}
                        </td>                        
                        <td class="d-flex float-left">
                            @if (auth()->user()->role == 'admin')
                                <form action="{{route('employees.destroy',$crs['id'])}}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method("DELETE")
                                    <button class="btn btn-danger mx-1 ">Delete</button>
                                 </form>
                            @endif
                                                                                   
                            <a class="btn btn-primary mx-1" href="{{route("employees.edit",$crs['id'])}}">Edit</a>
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