@extends("layouts.master")
@section("content")
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="d-flex justify-content-center">
            <h1>Doctors List</h1>
        </div>
        @if (auth()->user()->role != 'user')
            <div class="pl-0">
            <div class="d-flex w-100 justify-content-center pb-2">
                <a href="{{route('doctors.create')}}" class="btn btn-primary" style="width: 25%">Add</a>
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
                    @if (auth()->user()->role != 'user')
                       <th>
                        salary
                    </th>
                    <th>
                        Actions
                    </th> 
                    @endif
                    
                </thead>
                <tbody>
                    @foreach ($doctors as $index=>$doc)
                  <tr><td>
                            {{{$index +1}}}
                        </td>
                        <td>
                            {{$doc['name']}}
                        </td>
                        <td>
                            {{$doc['age']}}
                        </td>
                        <td>
                            {{$doc['address']}}
                        </td>
                        <td>
                            {{$doc['gender']}}
                        </td>
                        @if (auth()->user()->role != 'user')
                           <td>
                            {{$doc['salary']}}
                        </td>                      
                        
                        <td class="d-flex float-left">
                            @if (auth()->user()->role == 'admin')
                            <form action="{{route('doctors.destroy',$doc['id'])}}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method("DELETE")
                                <button class="btn btn-danger mx-1 ">Delete</button>
                            </form> 
                            @endif
                           
                            <a class="btn btn-primary mx-1" href="{{route("doctors.edit",$doc['id'])}}">Edit</a>
                          @endif                                                      
                            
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