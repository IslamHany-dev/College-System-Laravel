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
              <div class="card-header"><div class="card-title">Update Student</div></div>
              <form action="{{ route('students.update', $students['id'])}}" method="POST">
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
                      value="{{$students['name']}}"                      
                    />    
                    </div>
                    
                    @error("name")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                
                  </div>
                  <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/age.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="number"
                      class="form-control"
                      id="age"
                      name="age" 
                      value="{{$students['age']}}"                       
                    />  
                    </div>
                    
                    @error("age")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                  
                  </div>
                  <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/maps-and-flags.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="text"
                      class="form-control"
                      id="age" 
                      name="address"   
                      value="{{$students['address']}}"                    
                    /> 
                    </div>
                      
                    @error("address")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                  
                  </div>
                  <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/male-and-female.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <select name="gender" id="gender">
                        <option value="male" {{$students['gender']=='male'? 'selected': ''}}>Male</option>
                        <option value="female" {{$students['gender']=='female'? 'selected': ''}}>Female</option>
                    </select>
                    </div>
                   
                  </div>
                  <div>
                    <label for="doctor_id" class="form-label">Doctor_Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/presentation.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <select name="doctor_id" id="doctor_id" class="form-select">
                        <option value="">-- Select a Doctor --</option>
                        @foreach ($doctors as $doc)
                        <option value="{{$doc['id']}}" {{$doc['id'] == $students['doctor_id']? 'selected': ''}}>{{$doc['name']}}</option>   
                        @endforeach                                             
                    </select>                     
                  </div> 
                  @error("doctor_id")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                             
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