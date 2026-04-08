@extends('admin.index')
@section('admin')
<!--<link href="vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">-->

<style>
     thead th{
         font-family: 'Open Sans', sans-serif !important; 
    }
    .thead-success th{
        background-color:#8ED8F8 !important;
    }
    table{
        margin-bottom:20px !important;
    }
</style>



<div class="card-header">
    <h4 class="card-title">Image Gallery</h4>
</div>

@if(session('danger'))
<div id="successAlert" class="alert alert-danger">
    {{ session('danger') }}
</div>

<script>
    setTimeout(function () {
        $("#successAlert").fadeOut("fast");
    }, 5000);
</script>
@endif


@if(session('success'))
<div id="success" class="alert alert-success">
    {{ session('success') }}
</div>

<script>
    setTimeout(function () {
        $("#success").fadeOut("fast");
    }, 5000);
</script>
@endif

<div class="row gy-4">
    <div class="col-lg-8">
        <div class="outer-box">
            <div class="card-body">
                <div class="table-responsive" style="overflow-x: inherit;">
                    <table id="example4" class="display table table-bordered verticle-middle table-striped table-responsive-sm" style="min-width: 845px;">
                        <thead class="thead-success">
                            <tr>
                                <th>S.No</th>
                                <th>IMAGE</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($image_galleries as $key => $item)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td><img src="{{ url('public/gallery_images/'.$item->image) }}" style="height: 64px;max-width: 100%;"></td>

                                <td>
                                    <div class="d-flex">
                                        <a class="btn btn-info shadow btn-xs sharp me-2" href="javascript:void(0);" onclick="image_modal('{{ route('imageGallery.edit', encrypt($item->id) )}}')" title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <a href="javascript:void(0);" class="btn btn-danger shadow btn-xs sharp confirm-delete" data-href="{{route('imageGallery.destroy', $item->id)}}" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="outer-box">
            <form method="POST" action="{{ route('imageGallery.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row gy-1">
                        <div class=" col-md-12">
                           <h4 class="mb-3">Gallery Image</h4>
                            <input type="file" name="file" class="form-control" id="file" required />
                        </div>
                        <div class="col-md-12">
                           <div class="text-end">
                                <button class="btn btn-primary btn-md  w-100" type="submit">Add</button>
                           </div>
                        </div>
                    </div>
                </form>
        </div>
    </div>
</div>



@include('modals.create_edit_modal')
@include('modals.delete_modal')



<script>
 function image_modal(url){
      $.get(url, function(data){
          $('.create_edit_modal').modal('show');
          $('.create_edit_modal_content').html(data);
      });
  }
</script>


<!--<script src="vendor/sweetalert2/dist/sweetalert2.min.js"></script>-->
<!--<script src="js/plugins-init/sweetalert.init.js"></script>-->
<!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>-->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!--
<script>
$(document).ready(function() {
  $('a.btn-danger').click(function(event) {
    event.preventDefault(); 
    
    var deleteUrl = $(this).attr('href'); 
    
    Swal.fire({
      title: 'Are you sure?',
      text: "It will be permanently deleted!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = deleteUrl; 
      } else {
          
      }
    });
  });
});
</script>-->

<script>
  $(".confirm-delete").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      $("#delete-modal").modal("show");
      $("#delete-link").attr("href", url);
  });

  $(".confirm-cancel").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      $("#cancel-modal").modal("show");
      $("#cancel-link").attr("href", url);
  });

  $(".confirm-complete").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      $("#complete-modal").modal("show");
      $("#comfirm-link").attr("href", url);
  });

  $(".confirm-alert").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      var target = $(this).data("target");
      $(target).modal("show");
      $(target).find(".comfirm-link").attr("href", url);
      $("#comfirm-link").attr("href", url);
  });
</script>

  
  
@endsection