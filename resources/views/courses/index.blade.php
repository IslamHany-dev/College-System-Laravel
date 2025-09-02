@extends("layouts.master")
@section("content")
<div class="container mt-5">
    
    <div class="row justify-content-center mt-3">
        <div class="d-flex justify-content-center">
            <h1>Courses List</h1>
        </div>
        @if (auth()->user()->role != 'user')
            <div class="pl-0">
            <div class="d-flex w-100 justify-content-center pb-2">
                <a href="{{route('courses.create')}}" class="btn btn-primary" style="width: 25%">Add</a>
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
                        Cost
                    </th>
                    <th>
                        Hours
                    </th> 
                    @if (auth()->user()->role != 'user')
                      <th>
                        Actions
                    </th>   
                    @endif  
                                   
                </thead>
                <tbody>
                    @foreach ($courses as $index=>$crs)
                  <tr><td>
                            {{{$index +1}}}
                        </td>
                        <td>
                            {{$crs['name']}}
                        </td>
                        <td>
                            {{$crs['cost']}}
                        </td>
                        <td>
                            {{$crs['hours']}}
                        </td> 
                        @if (auth()->user()->role != 'user')
                          <td class="d-flex float-left">
                            @if (auth()->user()->role == 'admin')
                                <form action="{{route('courses.destroy',$crs['id'])}}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method("DELETE")
                                    <button class="btn btn-danger mx-1 ">Delete</button>
                                </form>
                            @endif                                                                                   
                            <a class="btn btn-primary mx-1" href="{{route("courses.edit",$crs['id'])}}">Edit</a>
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