var bxad_style_revision = 4;
var bxad_showjs_revision = 2;
var bx_script_bxad_slot_display_1_script_bxad_slot_display_1_bxad_slot_scheme_id = '_default';

var bxad_logging = 0;

function logger(msg)
{
   var logger = document.getElementById('bx_logger');
   if (logger && bxad_logging)
      logger.innerHTML += msg + '<br />';
}
function create_boxes_recrusive(_bx)
{
   try {
      if (window.create_boxes)
         create_boxes(_bx);
      else
         setTimeout(function() { create_boxes_recrusive(_bx); }, 200);
   } catch (err) {
      setTimeout(function() { create_boxes_recrusive(_bx); }, 200);
   }
}

var bx_script_bxad_slot_display_1_bxad_slot = new Object();
bx_script_bxad_slot_display_1_bxad_slot.id = 'script_bxad_slot_display_1_bxad_slot';
bx_script_bxad_slot_display_1_bxad_slot.serve_by_query = 'false';
bx_script_bxad_slot_display_1_bxad_slot.group_id = '';
bx_script_bxad_slot_display_1_bxad_slot.group_size = 0;
bx_script_bxad_slot_display_1_bxad_slot.css = 'on';
bx_script_bxad_slot_display_1_bxad_slot.create = 'no';
var bx_color  = new Object();
var bx_scheme = new Object();
var bx_attr   = new Object();
var bx_style  = new Object();
var pre_rule = new Object();
var pre_scheme   = new Object();

bx_script_bxad_slot_display_1_bxad_slot.onload = 'false';
bx_attr.oi = '30545262';
bx_attr.ci = '20838';
bx_attr.charset = 'iso-8859-2';
bx_attr.word = '';
bx_attr.id = 'script_bxad_slot_display_1_bxad_slot';
bx_scheme.width = '150';
bx_scheme.bx_cnt = '3';
bx_scheme.layout = 'vertical';
bx_color.background = 'f1f1f1';
bx_color.title = '0c3c9d';
bx_color.text = '000000';
bx_color.link = '9f9f9f';

bx_script_bxad_slot_display_1_bxad_slot.attr   = bx_attr;
bx_script_bxad_slot_display_1_bxad_slot.color  = bx_color;
bx_script_bxad_slot_display_1_bxad_slot.scheme = bx_scheme;
bx_script_bxad_slot_display_1_bxad_slot.style  = bx_style;
BXAD_BASE_ADDR = 'http://boksy.onet.pl';
var script = document.getElementById('script_bxad_slot_display_1');
if (script)
{
   var obj = document.createElement('div');
   obj.id  = 'script_bxad_slot_display_1_bxad_slot';
      script.parentNode.insertBefore(obj, script);
   var obj  = document.createElement('script');
   obj.type = 'text/javascript';
   obj.src  = 'http://boksy.onet.pl/boxes/261,20838,' + bx_script_bxad_slot_display_1_script_bxad_slot_display_1_bxad_slot_scheme_id + ',boxdef2.js';
      script.parentNode.insertBefore(obj, script);
   if (!document.getElementById('draw_boxes'))
   {
      var obj  = document.createElement('script');
      obj.type = 'text/javascript';
      obj.src  = 'http://boksy.onet.pl/boxes/6,draw_boxes.js';
      obj.id   = 'draw_boxes';
      script.parentNode.insertBefore(obj, script);
   }
   if (!document.getElementById('box_manager'))
   {
      var obj  = document.createElement('script');
      obj.type = 'text/javascript';
      obj.src  = 'http://boksy.onet.pl/boxes/15,box_manager2.js';
      obj.id   = 'box_manager';
      obj.onreadystatechange = function() { var t = document.getElementById('box_manager'); if (t.readyState == 'loaded' || t.readyState == 'complete') create_boxes_recrusive(bx_script_bxad_slot_display_1_bxad_slot); };
      obj.onload             = function() { create_boxes_recrusive(bx_script_bxad_slot_display_1_bxad_slot); };
      script.parentNode.insertBefore(obj, script);
   }
   else
      create_boxes_recrusive(bx_script_bxad_slot_display_1_bxad_slot);
}

