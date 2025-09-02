@extends("layouts.master")
@section("content")
<div class="container mt-5">
    
    <div class="row justify-content-center">
        <div class="d-flex justify-content-center">
            <h1>Departments List</h1>
        </div>
        <div class="pl-0">
            <div class="d-flex w-100 justify-content-center pb-2">
                <a href="{{route('students_courses.create')}}" class="btn btn-primary" style="width: 25%">Add</a>
            </div>
        </div>       
        <div class="row">
            <div class="card card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                    <th class="col-2">
                        #
                    </th>
                    <th class="col-5">
                        Student Name
                    </th>
                    <th class="col-5">
                        Course Name
                    </th>
                    <th class="col-3">                                      
                        Actions
                    </th>                
                </thead>
                <tbody>
                    @foreach ($students_courses as $index=>$crs)
                        <tr><td>
                                    {{{$index +1}}}
                                </td>
                                <td>
                                    {{$crs->student->name}}
                                </td> 
                                <td>
                                    {{$crs->course->name}}
                                </td> 
                                <td class="d-flex float-left">
                                    @if (auth()->user()->role == 'admin')
                                       <form action="{{route('students_courses.destroy',$crs['id'])}}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                        @csrf
                                        @method("DELETE")
                                        <button class="btn btn-danger mx-1 ">Delete</button>
                                         </form> 
                                    @endif                                                                                           
                                    <a class="btn btn-primary mx-1" href="{{route("students_courses.edit",$crs['id'])}}">Edit</a>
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