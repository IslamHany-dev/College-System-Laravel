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
              <div class="card-header"><div class="card-title">Edit Doctor's Data</div></div>
              <form action="{{ route('doctors.update', $doctors['id'])}}" method="POST">
                @csrf
                @method("PUT")
                <div class="card-body">
                  <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/presentation.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="text"
                      class="form-control"
                      id="name"
                      name="name"
                      value="{{$doctors['name']}}"                      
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
                      value="{{$doctors['age']}}"                       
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
                      value="{{$doctors['address']}}"                    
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
                        <option value="male" {{$doctors['gender']=='male'? 'selected': ''}}>Male</option>
                        <option value="female" {{$doctors['gender']=='female'? 'selected': ''}}>Female</option>
                    </select>
                    </div>
                    
                  </div>
                  <div>
                    <label for="salary" class="form-label">Salary</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/save-money.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="text"
                      class="form-control"
                      id="salary" 
                      name="salary"
                      value="{{$doctors['salary']}}"                       
                    /> 
                    </div>
                                      
                  </div> 
                  @error("salary")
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