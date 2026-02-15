@section('nav')
@php
   $user = auth()->user();
   $segment1 = request()->segment(1);
   $segment2 = request()->segment(2);
   $segment3 = request()->segment(3);
   $segment4 = request()->segment(4);
@endphp
   <nav class="iq-sidebar-menu">
      <ul id="iq-sidebar-toggle" class="iq-menu">
         <li>
            <a style="background: #daf0f3;color: #000;">
               <i class="las la-city "></i>  <span> {!!permitted_units()!!} </span>

            </a>
         </li>
         <li class="@if($segment1 == '') active @endif">
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
         </li>
         {{-- @if(auth()->user()->module_permission('HR'))
         <li>
            <a href="{{ url('/hr') }}" class="iq-waves-effect"><i class="las la-users"></i><span>HR</span></a>
         </li>
         @endif   --}}
      
         @if(auth()->user()->module_permission('Merchandising'))
         <li>
            <a href="{{ url('/merchandising') }}" class="iq-waves-effect"><i class="las la-tshirt"></i><span>Merchandising</span></a>
         </li>
         @endif

      </ul>
   </nav>
@endsection
