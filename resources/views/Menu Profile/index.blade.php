<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Bootstrap 5</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .profile-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .header-gradient {
            background: linear-gradient(45deg, #a38944);
            height: 120px;
        }
        .avatar-container {
            margin-top: -60px;
            padding-left: 30px;
        }
        .avatar-placeholder {
            width: 120px;
            height: 120px;
            border: 5px solid #fff;
            border-radius: 15px;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #adb5bd;
        }
        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #6c757d;
            margin-bottom: 2px;
        }
        .info-value {
            font-weight: 500;
            color: #212529;
        }
        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .btn-update {
            background-color: #a38944;
        }

        .btn-back{
            text-align: center;
            text-decoration: none;
            color: red;
            font-size: 1.3rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card profile-card shadow">
                <div class="header-gradient"></div>

                <div class="card-body p-0">
                    <div class="avatar-container d-flex align-items-end mb-4">
                        <div class="avatar-placeholder shadow">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="ms-3 mb-2">
                            <h3 class="mb-0 fw-bold">{{ $user['name'] }}</h3>
                        </div>
                    </div>

                    <div class="px-4 pb-5">
                        <div class="row g-4 mt-2">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded-3 bg-white">
                                    <div class="icon-box bg-primary-subtle text-primary">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <div class="info-label">Email</div>
                                        <div class="info-value">{{ $user['email'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded-3 bg-white">
                                    <div class="icon-box bg-success-subtle text-success">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div>
                                        <div class="info-label">No. Telepon</div>
                                        <div class="info-value">{{ $user['no_tlp'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded-3 bg-white">
                                    <div class="icon-box bg-info-subtle text-info">
                                        <i class="fas fa-venus-mars"></i>
                                    </div>
                                    <div>
                                        <div class="info-label">Jenis Kelamin</div>
                                        <div class="info-value">{{ $user['jenis_kelamin'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 border rounded-3 bg-white">
                                    <div class="icon-box bg-warning-subtle text-warning">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div>
                                        <div class="info-label">Alamat</div>
                                        <div class="info-value text-truncate" style="max-width: 200px;">{{ $user['address'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-grid">
                            <button class="btn btn-light btn-update btn-lg shadow-sm" style="border-radius: 12px;">
                                <i class="fas fa-edit me-2"></i> Perbarui Profil
                            </button>
                        </div>
                        <div class="mt-3 d-grid">
                            <a href="/" class="btn-back">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
