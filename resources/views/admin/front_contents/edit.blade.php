@extends('admin.layouts.master')

@section('content')
    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner">
                                        <form action="{{route('admin.frontContent.update', encrypt($front_contents->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="title_of_content" class="form-label">Title</label>
                                                        <div class="form-control-wrap">
                                                            <input type="text" class="form-control" name="title_of_content" id="title_of_content" value="{{old('title_of_content', $front_contents->title_of_content)}}" placeholder="Enter title">
                                                            @error('title_of_content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="description_of_content" class="form-label">Description</label>
                                                        <div class="form-control-wrap">
                                                            <textarea class="form-control" name="description_of_content" id="description_of_content" placeholder="Enter description">{{old('description_of_content', $front_contents->description_of_content)}}</textarea>
                                                            @error('description_of_content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="image_of_content" class="form-label">Icon Link</label>
                                                        <div class="form-control-wrap">
                                                            <input type="text" class="form-control" name="image_of_content" id="image_of_content" value="{{old('image_of_content', $front_contents->image_of_content)}}" placeholder="Enter Icon Link">
                                                            @error('image_of_content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div><!-- card -->
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->
@endsection
