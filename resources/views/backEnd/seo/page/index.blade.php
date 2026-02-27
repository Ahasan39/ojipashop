@extends('backEnd.layouts.master')
@section('title','General Setting Manage')

@section('css')
<link href="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-box">
                    <div class="page-title-right">
                           <a href="{{ route('seo.page.create') }}" class="btn btn-primary rounded-pill">Create</a>
                    </div>
                    <h4 class="page-title"> SEO Manage</h4>
                </div>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                    <thead>
                     <tr>
    <th>SL</th>
    <th>Website</th>
    <th>URL</th>
    <th>Meta Title</th>
    <th>Meta Description</th>
    <th>Social Image</th>
    <th>Status</th>
    <th>Action</th>
</tr>
                    </thead>
                
                
                    <tbody>
                      @foreach($seo_data as $key=>$value)
<tr>
    <td>{{$loop->iteration}}</td>

    <td>{{$value->website_name ?? '-'}}</td>

    <td>{{$value->url}}</td>

    <td>{{$value->meta_title ?? '-'}}</td>

    <td>
        {{ Str::limit($value->meta_description, 50) }}
    </td>

    <td>
        @if($value->social_image)
            <img src="{{asset($value->social_image)}}" class="backend-image" alt="">
        @endif
    </td>

    <td>
        @if($value->status==1)
            <span class="badge bg-soft-success text-success">Active</span>
        @else
            <span class="badge bg-soft-danger text-danger">Inactive</span>
        @endif
    </td>

    <td>
        <div class="button-list">

    
                <button type="button" class="btn btn-xs btn-secondary change-confirm">
                    <i class="fe-thumbs-down"></i>
                </button>
          
              
                <button type="button" class="btn btn-xs btn-success change-confirm">
                    <i class="fe-thumbs-up"></i>
                </button>
     

            {{-- Edit --}}
            <a href="{{route('seo.page.edit',$value->id)}}" 
               class="btn btn-xs btn-primary">
               <i class="fe-edit-1"></i>
            </a>

        </div>
    </td>
</tr>
@endforeach

                    </tbody>
                </table>
 
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
   </div>
</div>
@endsection


@section('script')
<!-- third party js -->
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-buttons/js/buttons.flash.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/datatables.net-select/js/dataTables.select.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="{{asset('/public/backEnd/')}}/assets/js/pages/datatables.init.js"></script>
<!-- third party js ends -->
@endsection