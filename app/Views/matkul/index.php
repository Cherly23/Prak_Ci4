<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Data Mata Kuliah</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p>
        <?= esc(session()->getFlashdata('success')) ?>
    </p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p>
        <?= esc(session()->getFlashdata('error')) ?>
    </p>
<?php endif; ?>

<p>
    <a href="<?= site_url('mata-kuliah/create') ?>">
        + Tambah Mata Kuliah
    </a>
</p>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        <?php if (empty($matkul)): ?>

            <tr>
                <td colspan="5">Data mata kuliah belum tersedia.</td>
            </tr>

        <?php else: ?>

            <?php foreach ($matkul as $i => $mkl): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($mkl['kode']) ?></td>
                    <td><?= esc($mkl['matkul']) ?></td>
                    <td><?= esc($mkl['sks']) ?></td>

                    <td>
                        <a href="<?= site_url('mata-kuliah/edit/' . $mkl['id']) ?>">
                            Edit
                        </a>

                        <form
                            action="<?= site_url('mata-kuliah/delete/' . $mkl['id']) ?>"
                            method="post"
                            style="display:inline"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                        >
                            <?= csrf_field() ?>

                            <button type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>
</table>

<?= $this->endSection() ?>
