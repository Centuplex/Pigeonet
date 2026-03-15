$(document).ready(function(){
    $("#search").keyup(function(){
        var search = $("#search").val();
        $.ajax({
            method: 'post',
            data: {
                ajax: 1,
                search: search
            },
            success: function(res){
                $(".profiles").html(res);
            }
        });
    });
});
