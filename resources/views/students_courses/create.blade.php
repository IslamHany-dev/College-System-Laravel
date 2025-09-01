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
              <div class="card-header"><div class="card-title">Add an Student_Course Book</div></div>
              <form action="{{route("students_courses.store")}}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="mb-3">
                    <label for="name" class="form-label">Student Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/user.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <select name="student_id" id="name">
                        <option value="">-- Select Student --</option>
                        @foreach ($students as $std)
                        <option value="{{$std->id}}">{{$std->name}}</option>
                        @endforeach                        
                    </select>                     
                  </div>
                     
                    @error("student_id")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                
                  </div>
                  <div class="mb-3">
                    <label for="course" class="form-label">Course Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/computer.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <select name="course_id" id="course">
                        <option value="">-- Select a Course --</option> 

                        @foreach ($courses as $c)
                        <option value="{{$c->id}}">{{$c->name}}</option>   
                        @endforeach     

                    </select>                   
                  </div>
                     
                    @error("course_id")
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