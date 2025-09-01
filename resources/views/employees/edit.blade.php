@extends("layouts.master")
@section("content")
    <div class="app-content mt-5">
      <!--begin::Container-->
      <div class="container-fluid d-flex justify-content-center">
        <!--begin::Row-->
        <div class="row g-4 w-100 d-flex justify-content-center">
          
          <!--begin::Col-->
          <div class="col-md-8">
            <!--begin::Quick Example-->
            <div class="card card-primary card-outline mb-4">
              <!--begin::Header-->
              <div class="card-header"><div class="card-title">Edit Employee's Data</div></div>
              <form action="{{ route('employees.update', $employee['id'])}}" method="POST">
                @csrf
                @method("PUT")
                <div class="card-body">
                  <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/user.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="text"
                      class="form-control"
                      id="name"
                      name="name"
                      value="{{$employee['name']}}"                      
                    /> 
                    </div>
                      
                    @error("name")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                
                  </div>
                  <div class="mb-3">
                    <label for="mn" class="form-label">Manager_Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/manager.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <select name="manager_id" id="mn" class="form-control">
                        <option value="">-- Select a Manager --</option> 

                        @foreach ($managers as $m)
                        <option value="{{ $m->id }}" {{ $employee->manager_id == $m->id ? 'selected' : '' }}>
                            {{ $m->name }}
                        </option>   
                        @endforeach    

                    </select>  
                    </div>
                   
                    @error("manager_id")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                  
                  </div>                                                                      
                  <div class="card-footer d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary w-25">Submit</button>
                  </div>
               
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection