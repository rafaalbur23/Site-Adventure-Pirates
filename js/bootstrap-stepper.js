$(document).ready(function(){
      $('.btn-number').click(function(e){
        var type = $(this).attr('data-type');
        var field = $(this).attr('data-field');
        var input = $('input[name ='+ field +']');
        var min = input.attr('min');
        var max = input.attr('max');


        min = parseInt(min);
        max = parseInt(max);
        var currentVal;
        var value = input.val();

        if(type == 'minus')
        {

            if(value>min)
            {
                currentVal = parseInt(value) - 1;
                input.val(currentVal).change();
            }
        }

        if(type == 'plus')
        {
            if(value<max)
            {
                currentVal = parseInt(value) + 1;
                input.val(currentVal).change();
            }
        }

      });

      $('.input-number').change(function(){
        var min = $(this).attr('min');
        var max = $(this).attr('max');
        var val = $(this).val();
        var name = $('.input-number').attr('name');

        if(val == min)
        {
             $(".btn-number[data-type='minus'][data-field='"+name+"']").attr('disabled','true');
        }
        else $(".btn-number[data-type='minus'][data-field='"+name+"']").removeAttr('disabled');

        if(val == max)
        {
             $(".btn-number[data-type='plus'][data-field='"+name+"']").attr('disabled','true');
        }
        else $(".btn-number[data-type='plus'][data-field='"+name+"']").removeAttr('disabled');
      })
	  
$('.input-number').focusin(function(){
   $(this).data('oldValue', $(this).val());
});

$('.input-number').change(function() {
    
    minValue =  parseInt($(this).attr('min'));
    maxValue =  parseInt($(this).attr('max'));
    valueCurrent = parseInt($(this).val());
    
    name = $(this).attr('name');
    if(valueCurrent >= minValue) {
        $(".btn-number[data-type='minus'][data-field='"+name+"']").removeAttr('disabled')
    } else {
        $(this).val($(this).data('oldValue'));
    }
    if(valueCurrent <= maxValue) {
        $(".btn-number[data-type='plus'][data-field='"+name+"']").removeAttr('disabled')
    } else {
        $(this).val($(this).data('oldValue'));
    }
    
    
});

$(".input-number").keydown(function (e) {
        // Allow: backspace, delete, tab, escape, enter and .
        if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
             // Allow: Ctrl+A
            (e.keyCode == 65 && e.ctrlKey === true) || 
             // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
                 // let it happen, don't do anything
                 return;
        }
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    });
});