<?= $this->extend("default"); ?>

<?= $this->section('content') ?>

<h1 class="primary mb-4">Add Product</h1>

<form action="products" method="post">
  <label class="form-label" for="">Product Number</label>
  <input class="form-control" type="text" name="pro_no">

  <label class="form-label" for="">Product Code</label>
  <input class="form-control" type="text" name="pro_code">

  <label class="form-label" for="">Product Title</label>
  <input class="form-control" type="text" name="pro_title">

  <label class="form-label" for="">Product Price</label>
  <input class="form-control" type="text" name="pro_price">

  <br>

  <button class="btn btn-primary mb-5">Add</button>

  <?php if (session()->getFlashdata("success")): ?>
    <div class="alert alert-success" role="alert">
      <?= session()->getFlashdata("success") ?>
    </div>
  <?php endif; ?>
</form>

<?= $this->endSection() ?>