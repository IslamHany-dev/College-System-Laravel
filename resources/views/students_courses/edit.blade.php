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
              <div class="card-header"><div class="card-title">Edit Student'Course book</div></div>
              <form action="{{ route('students_courses.update', $students_courses['id'])}}" method="POST">
                @csrf
                @method("PUT")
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
                            <option value="{{ $std->id }}" {{ $students_courses->student_id == $std->id ? 'selected' : '' }}>
                                {{ $std->name }}
                            </option>
                        @endforeach

                    </select>                  
                  </div>
                   
                    @error("student_id")
                       <p class="alert alert-danger">{{$message}}</p> 
                    @enderror                 
                  </div>
                  <div class="mb-3">
                    <label for="mn" class="form-label">Course Name</label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <img src="{{asset('asset/img/computer.png')}}" alt="" style="width:20px; height: 20px;">
                      </span>
                      <select name="course_id" id="mn">
                        <option value="">-- Select Course --</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}" {{ $students_courses->course_id == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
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