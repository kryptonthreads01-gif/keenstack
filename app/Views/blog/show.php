<?php /** @var array $post */ ?>
<section class="container py-5">
	<h2 class="fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h2>
	<p class="text-muted">Published just now</p>
	<p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
	<hr>
	<h5>Leave a comment</h5>
	<form action="/blog/<?= htmlspecialchars($post['slug']) ?>/comment" method="post" class="row g-2">
		<div class="col-md-6"><input class="form-control" name="name" placeholder="Your name"></div>
		<div class="col-12"><textarea class="form-control" name="comment" rows="3" placeholder="Comment"></textarea></div>
		<div class="col-12"><button class="btn btn-outline-primary">Submit</button></div>
	</form>
</section>

