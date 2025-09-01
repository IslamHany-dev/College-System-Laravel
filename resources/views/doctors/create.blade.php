@extends("layouts.master")
@section("content")
 <!--begin::App Main-->
    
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
              <div class="card-header"><div class="card-title">Add a Doctor</div></div>
              <form action="{{route("doctors.store")}}" method="POST">
                @csrf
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
                        id="address"
                        name="address"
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
                      <select name="gender" id="gender" class="form-control">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                    </div>
                  </div>
                  <div class="mb-3">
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
                      />
                    </div>
                    @error("salary")
                      <p class="alert alert-danger">{{$message}}</p> 
                    @enderror
                  </div>                            
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
               
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection