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
              <div class="card-header"><div class="card-title">Add a Course</div></div>
              <form action="{{route("courses.store")}}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/computer.png')}}" alt="" style="width:20px; height: 20px;">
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
                    <label for="Cost" class="form-label">Cost</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/lowest-price.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="number"
                      class="form-control"
                      id="Cost"
                      name="cost"                        
                    />   
                    </div>
                   
                    @error("cost")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                  
                  </div>
                  <div class="mb-3">
                    <label for="Hours" class="form-label">Hours</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/clock.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <input
                      type="text"
                      class="form-control"
                      id="Hours" 
                      name="hours"                       
                    /> 
                    </div>
                   
                    @error("hours")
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