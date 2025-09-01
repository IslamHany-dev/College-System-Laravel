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
              <div class="card-header"><div class="card-title">Add New User</div></div>
              <form action="{{route("users.store")}}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="mb-3">
                    <label for="name" class="form-label">User Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/user.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="text"
                      class="form-control"
                      id="name"
                      name="name"/>
                    </div>
                        
                    @error("name")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/arroba.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="email"
                      class="form-control"
                      id="email"
                      name="email"                        
                    />  
                    </div>
                    
                    @error("email")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                  
                  </div>
                  <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/padlock.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="password"
                      class="form-control"
                      id="password"
                      name="password"                      
                      />  
                    </div>
                     
                    @error("password")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                  
                  </div>                                             
                  <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirme Password </label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/access.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="password"
                      class="form-control"
                      id="password_confirmation"
                      name="password_confirmation"                      
                      /> 
                    </div>
                      
                    @error("password_confirmation")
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