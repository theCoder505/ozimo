@extends('admin.layouts.app')

@section('title')
    See All Powerpoint Slides | {{ $appname }}
@endsection

@section('content')
    <style>
        .user_image {
            width: 65px;
            height: 65px;
            border-radius: 50%;
        }

        .btn-warning {
            background: orange;
        }

        .btn-primary {
            background: #1cb7c7 !important;
        }

        .no-radius {
            border-radius: 0px !important;
            border: none !important;
            padding: 10px !important;
        }

        label {
            font-weight: 600;
        }
    </style>
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">


                <div class="col-12 allAlerts">
                    @if (session()->has('alertMsg'))
                        <div class="alert text-center {{ session()->get('type') }} alert-dismissible fade show"
                            role="alert">
                            {{ session()->get('alertMsg') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>





                <div class="showAddNewPost mb-5">
                    <div class="add_posts_form">
                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    Add Powerpoint
                                </h2>
                            </div>
                        </div>

                        <div class="pptx_form">
                            <form action="/admin/add-new-pptx-file" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="">Choose Category</label>
                                    <select name="pptx_category" class="form-control">
                                        @forelse ($all_ppt_categories as $ppt_cat)
                                            <option value="{{ $ppt_cat->category_name }}">{{ $ppt_cat->category_name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label for="">Title</label>
                                    <input type="text" class="form-control" required placeholder="Type Title..."
                                        name="pptx_title" required>
                                </div>


                                <div class="form-group">
                                    <label for="">Choose Slide Images</label>
                                    <input type="file" class="form-control" required name="pptx_slides[]"
                                        accept="image/*" multiple>
                                </div>

                                <button class="btn btn-dark btn-block btn-lg no-radius">Add Powerpoint</button>
                            </form>
                        </div>
                    </div>




                    <div class="add_posts_form">

                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    All Powerpoints
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Open</th>
                                        <th scope="col">Change</th>
                                        <th scope="col">Update</th>
                                        <th scope="col">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pptx_slides_data as $key => $item)
                                        <tr>
                                            <form action="/admin/update-pptx-data" method="post"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <td>
                                                    {{ $key + 1 }}
                                                </td>

                                                <td>
                                                    <input type="hidden" name="pptx_serial" value="{{ $item->sno }}">
                                                    <select name="ppt_category" class="form-control">
                                                        @forelse ($all_ppt_categories as $ppt_cat)
                                                            <option @if ($ppt_cat->category_name == $item->ppt_category) selected @endif
                                                                value="{{ $ppt_cat->category_name }}">
                                                                {{ $ppt_cat->category_name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </td>

                                                <td>
                                                    <input type="text" class="form-control" name="ppt_title"
                                                        value="{{ $item->ppt_title }}" required>
                                                </td>

                                                <td>
                                                    <div class="btn btn-sm btn-info" data-id="{{ $item->sno }}"
                                                        onclick="openPptx(this)">Click</div>
                                                </td>

                                                <td>
                                                    <input type="file" name="pptx_slides[]" id="update_pptx_file"
                                                        class="form-control" accept="image/*" multiple>
                                                </td>

                                                <td>
                                                    <button class="btn  px-3 btn-dark btn-sm">Update</button>
                                                </td>

                                                <td>
                                                    <a href="/admin/remove-powerpoint/{{ $item->sno }}"
                                                        class="btn px-3 btn-danger btn-sm">Remove</a>
                                                </td>
                                            </form>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>


                    </div>




                    <div class="add_posts_form">
                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    Powerpoint Categories
                                </h2>
                            </div>
                        </div>

                        <table class="table table-striped" id="usersList">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Update</th>
                                    <th scope="col">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($all_ppt_categories as $key => $categories)
                                    <tr>
                                        <form action="/admin/update-ppt-category" method="post">
                                            @csrf

                                            <td>
                                                {{ $key + 1 }}
                                            </td>

                                            <td>
                                                <input type="hidden" name="category_serial"
                                                    value="{{ $categories->sno }}">
                                                <input type="text" class="form-control" name="category_name"
                                                    value="{{ $categories->category_name }}" required>
                                            </td>

                                            <td>
                                                <button class="btn  px-3 btn-dark btn-sm">Update</button>
                                            </td>

                                            <td>
                                                <a href="/admin/remove-category/{{ $categories->sno }}"
                                                    class="btn px-3 btn-danger btn-sm">Remove</a>
                                            </td>
                                        </form>
                                    </tr>

                                @empty
                                @endforelse
                                <tr>
                                    <form action="/admin/add-new-category" method="post">
                                        @csrf
                                        <td colspan="2">
                                            <input type="text" class="form-control" placeholder="Add New Category"
                                                name="category_name">
                                        </td>
                                        <td colspan="2">
                                            <button class="btn btn-info">Add Category</button>
                                        </td>
                                    </form>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
        </div>
    </div>



    <!-- Modal -->
    <div class="modal fade" id="pptxModal" tabindex="-1" aria-labelledby="pptxModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pptxModalLabel">Powerpoint Slides</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="slide_images"></div>
                </div>
            </div>
        </div>
    </div>




    <script>
        $(".pptxs").addClass("active");

        let table = new DataTable('#usersList');


        function openPptx(passedThis) {
            let pptxId = $(passedThis).attr("data-id");
            $(".slide_images").html('');

            $.ajax({
                type: "GET",
                url: "/admin/fetch-pptx-details/" + pptxId,
                cache: false,
                success: function(response) {
                    for (let i = 0; i < response.length; i++) {
                        $(".slide_images").append('<img src="/' + response[i] + '" alt="" class="slide">');
                    }
                    $("#pptxModal").modal("show");
                }
            });
        }
    </script>
@endsection
