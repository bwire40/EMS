<?php if(is_object($instruction)):?>

<center><h5>Delete instruction</h5></center>

<form method="post" enctype="multipart/form-data">
	
		<?php if(count($errors) > 0):?>
		<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
		  <strong>Errors:</strong>
		   <?php foreach($errors as $error):?>
		  	<br><?=$error?>
		  <?php endforeach;?>
		  <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
		    <span aria-hidden="true">&times;</span>
		  </span>
		</div>
		<?php endif;?>

	<label>instruction:</label>
	<textarea readonly class="form-control" name="instruction" placeholder="Type your instruction here"><?=get_var('instruction',$instruction->instruction)?></textarea>
	<div class="input-group mb-3 pt-3">
	  <label class="input-group-text" for="inputGroupFile01">Comment(optional)</label>
	  <input readonly type="text" name="comment" value="<?=get_var('comment',$instruction->comment)?>" class="form-control" placeholder="Comment">
	</div>
 
	<div>
		<?php if(file_exists($instruction->image)):?>
		<img src="<?=ROOT.'/'.$instruction->image?>" class="d-block mx-auto w-50">
		<?php endif;?>
	</div>
 
	<a href="<?=ROOT?>/single_testtask$row->test_id?>">
		<button type="button" class="btn btn-primary"><i class="fa fa-chevron-left"></i>Back</button>
	</a>

	<button class="btn btn-danger float-end">Delete</button>
	<div></div>
</form>

<?php else:?>
	Sorry that instruction was not found!
	<br>
	<a href="<?=ROOT?>/single_task/<?=$row->test_id?>">
		<button type="button" class="btn btn-primary"><i class="fa fa-chevron-left"></i>Back</button>
	</a>
<?php endif;?>