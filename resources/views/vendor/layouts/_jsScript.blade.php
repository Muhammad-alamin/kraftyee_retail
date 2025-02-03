
<script src="{{asset('assets/js/bundle.js')}}"></script>
<script src="{{asset('assets/js/scripts.js')}}"></script>
<script src="{{asset('assets/js/charts/chart-ecommerce.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script type="text/javascript" >
    $( function() {
        $( "#report" ).datepicker({
            dateFormat:'dd/mm/yy',
        });

    } );

    $(document).ready(function() {
        $('#summernote').summernote();
    });

    $(document).ready(function () {
        $(document).on('change', 'select[name="payout_payment_method"]', function () {
        $('.payout-payment-wrapper').addClass('d-none');
        $('#payout-payment-' + $(this).val()).removeClass('d-none');
        });
    });

    $(document).ready(function () {
        $('select[name="vendor_id"]').on('change',function () {
            var vendor_id = $(this).val();
            if(vendor_id){
                $.ajax({
                    url: "{{url('/get/user-list/')}}/" + vendor_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#brand_id").empty();
                        $.each(data,function (key,value) {
                            $("#brand_id").append('<option value="'+value.id+'">'+value.brand_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
    // Initialize category change handler
    $('select[name="category_id"]').on('change', function () {
        var category_id = $(this).val();
        loadParentSubCategories(category_id);
    });

    // Load parent subcategories on page load if category exists
    @if(old('category_id'))
        loadParentSubCategories({{ old('category_id') }}, {{ old('parent_sub_cat') ?? 'null' }});
    @endif

    function loadParentSubCategories(categoryId, selectedId = null) {
        if (categoryId) {
            $.ajax({
                url: "{{ url('/vendor/get/parent_sub_cat-list/') }}/" + categoryId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $('#parent_sub_cat').empty().append('<option selected disabled>Select Sub Category</option>');
                    $.each(data, function(key, value) {
                        $('#parent_sub_cat').append($('<option>', {
                            value: value.id,
                            text: value.sub_cat_name,
                            selected: (value.id == selectedId)
                        }));
                    });

                    // If selectedId exists, load child subcategories
                    if (selectedId) {
                        loadChildSubCategories(selectedId, {{ old('child_sub_cat') ?? 'null' }});
                    }
                }
            });
        }
    }

    // Parent subcategory change handler
    $('select[name="parent_sub_cat"]').on('change', function () {
        var parent_sub_cat_id = $(this).val();
        loadChildSubCategories(parent_sub_cat_id);
    });

    function loadChildSubCategories(parentSubCatId, selectedId = null) {
        if (parentSubCatId) {
            $.ajax({
                url: "{{ url('/vendor/get/child_sub_cat-list/') }}/" + parentSubCatId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $('#child_sub_cat').empty().append('<option selected disabled>Select Sub Category</option>');
                    $.each(data, function(key, value) {
                        $('#child_sub_cat').append($('<option>', {
                            value: value.id,
                            text: value.child_sub_cat_name,
                            selected: (value.id == selectedId)
                        }));
                    });
                }
            });
        }
    }

    // Initial load if parent subcategory exists
    @if(old('parent_sub_cat'))
        loadChildSubCategories({{ old('parent_sub_cat') }}, {{ old('child_sub_cat') ?? 'null' }});
    @endif
});
</script>


