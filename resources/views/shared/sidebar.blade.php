 <!--begin::Sidebar-->
 <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark" 
 style="background: linear-gradient(to bottom, #0d47a1, #1976d2, #42a5f5)!important;">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="{{route('home')}}" class="brand-link">
      <!--begin::Brand Image-->
      <img
        src="{{asset("asset/img/AdminLTELogo.png")}}"
        alt="AdminLTE Logo"
        class="brand-image opacity-75 shadow"
      />
      <!--end::Brand Image-->
      <!--begin::Brand Text-->
      <span class="brand-text fw-light">NTI Institute</span>
      <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->
  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <!--begin::Sidebar Menu-->
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="navigation"
        aria-label="Main navigation"
        data-accordion="false"
        id="navigation">
        <li class="nav-item ">
          <a href="#" class="nav-link ">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Doctors
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">

            @if (auth()->user()->role != 'user')
            <li class="nav-item">
              <a href="{{route("doctors.create")}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>Add</p>
              </a>
            </li>
            @endif 

            <li class="nav-item">
              <a href="{{route("doctors.index")}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>List</p>
              </a>
            </li>              
          </ul>
        </li>          
        <li class="nav-item ">
          <a href="#" class="nav-link ">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Students
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">

            @if (auth()->user()->role != 'user')
            <li class="nav-item">
              <a href="{{route("students.create")}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>Add</p>
              </a>
            </li>
            @endif
           
            <li class="nav-item">
              <a href="{{route("students.index")}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>List</p>
              </a>
            </li>              
          </ul>
        </li>          
        <li class="nav-item ">
          <a href="#" class="nav-link ">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Courses
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if (auth()->user()->role != 'user')
              <li class="nav-item">
              <a href="{{route("courses.create")}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>Add</p>
              </a>
            </li>
            @endif
            
            <li class="nav-item">
              <a href="{{route("courses.index")}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>List</p>
              </a>
            </li>              
          </ul>
        </li>    
        @if (auth()->user()->role != 'user')
         <li class="nav-item ">
          <a href="#" class="nav-link ">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Employees
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">            
                <li class="nav-item">
              <a href="{{route('employees.create')}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>Add</p>
              </a>
            </li>           
            
            <li class="nav-item">
              <a href="{{route('employees.index')}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>List</p>
              </a>
            </li>              
          </ul>
        </li>  
        @endif      
                 
        <li class="nav-item ">
          <a href="#" class="nav-link ">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Departments
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if (auth()->user()->role != 'user')
              <li class="nav-item">
              <a href="{{route('departments.create')}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>Add</p>
              </a>
            </li>
            @endif
            
            <li class="nav-item">
              <a href="{{route('departments.index')}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>List</p>
              </a>
            </li>              
          </ul>
        </li>    
        @if (auth()->user()->role != 'user')
         <li class="nav-item ">
          <a href="#" class="nav-link ">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Students_Courses
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{route('students_courses.create')}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>Add</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{route('students_courses.index')}}" class="nav-link">
                <i class="nav-icon bi bi-circle"></i>
                <p>List</p>
              </a>
            </li>              
          </ul>
        </li>  
        @endif    

        @if (auth()->user()->role != 'user')
              <li class="nav-item ">
              <a href="#" class="nav-link ">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>
                  Users
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
            
              <li class="nav-item">
                <a href="{{route('users.create')}}" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Add</p>
                </a>
              </li>          
                            
              <li class="nav-item">
                <a href="{{route('users.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>List</p>
                </a>
              </li>              
            </ul>
          </li> 
         @endif    
         
        <div>
          @if(Auth::check())
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
          </form>
          @else
          <a class="btn btn-primary d-inline" href="{{route('login')}}">Login</a>         
          @endif                
            
        </div>                
      </ul>
      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->