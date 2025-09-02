@extends("layouts.master")
@section("content")
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="d-flex justify-content-center">
            <h1>Students List</h1>
        </div>
        @if (auth()->user()->role != 'user')
             <div class="pl-0">
                <div class="d-flex w-100 justify-content-center pb-2">
                    <a href="{{route('students.create')}}" class="btn btn-primary" style="width: 25%">Add</a>
                </div>
            </div>  
        @endif
        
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
                        age
                    </th>
                    <th>
                        address
                    </th>
                    <th>
                        gender
                    </th>
                    <th>
                        Doctor_name
                    </th>
                    @if (auth()->user()->role != 'user')
                         <th>
                             Actions
                         </th> 
                    @endif
                    
                </thead>
                <tbody>
                    @foreach ($students as $index => $std)
                  <tr>
                        <td>
                            {{$index +1}}
                        </td>
                        <td>
                            {{$std['name']}}
                        </td>
                        <td>
                            {{$std['age']}}
                        </td>
                        <td>
                            {{$std['address']}}
                        </td>
                        <td>
                            {{$std['gender']}}
                        </td>
                        <td>
                            {{$std->doctor->name?? '---'}}
                        </td>
                        @if (auth()->user()->role != 'user')
                          <td class="d-flex float-left">
                                @if (auth()->user()->role == 'admin')
                                  <form action="{{route('students.destroy',$std['id'])}}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method("DELETE")
                                    <button class="btn btn-danger mx-1 ">Delete</button>
                                 </form>  
                                @endif                                                                                       
                                <a class="btn btn-primary mx-1" href="{{route("students.edit",$std['id'])}}">Edit</a>
                            </td>  
                        @endif                        
                  </tr>                        
                    @endforeach                        
                </tbody>
              </table>
            </div>
        </div>
    </div>
</div>
@endsection