<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Profil Karyawan | Full Features</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --success: #2ec4b6;
            --warning: #ff9f1c;
            --danger: #e71d36;
            --dark: #011627;
            --light: #f8f9fa;
        }

        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; margin: 0; padding: 40px 20px; }
        .container { max-width: 1100px; margin: 0 auto; }

        h1 { text-align: center; font-weight: 800; font-size: 2.5rem; color: var(--dark); margin-bottom: 40px; }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            border-radius: 24px; padding: 35px; border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05); margin-bottom: 50px;
        }

        .flex-row { display: flex; gap: 30px; flex-wrap: wrap; }
        .form-left { flex: 1; min-width: 320px; display: flex; flex-direction: column; gap: 15px; }
        .form-right { flex: 0 0 320px; text-align: center; }

        input, select, textarea {
            width: 100%; padding: 12px; border-radius: 12px;
            border: 1px solid #e2e8f0; background: white; transition: 0.3s; font-size: 0.95rem;
        }

        /* Camera Controls */
        #video { width: 100%; border-radius: 15px; background: #000; transform: scaleX(-1); border: 3px solid white; }
        .camera-controls { display: flex; gap: 10px; margin-top: 10px; }
        
        .btn { border: none; border-radius: 10px; padding: 10px 15px; font-weight: 700; cursor: pointer; transition: 0.2s; color: white; display: flex; align-items: center; justify-content: center; gap: 5px; }
        .btn-on { background: var(--success); flex: 1; }
        .btn-off { background: var(--danger); flex: 1; }
        .btn-snap { background: var(--primary); width: 100%; margin-top: 10px; }
        .btn-submit { background: var(--dark); width: 100%; margin-top: 20px; padding: 15px; }

        /* Grid Karyawan */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        .employee-card {
            background: white; border-radius: 20px; padding: 25px; text-align: center; 
            position: relative; transition: 0.3s; border: 1px solid #f1f5f9;
        }
        .employee-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .profile-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 4px solid #f8fafc; }

        /* Edit & Delete Buttons */
        .action-btns { position: absolute; top: 15px; right: 15px; display: flex; gap: 5px; }
        .btn-icon { width: 30px; height: 30px; border-radius: 50%; border: none; cursor: pointer; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
        .btn-edit { background: var(--warning); }
        .btn-delete { background: var(--danger); }

        /* Modal Style */
        .modal {
            display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); align-items: center; justify-content: center;
        }
        .modal-content { background: white; width: 90%; max-width: 500px; padding: 30px; border-radius: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Sistem Profil Karyawan</h1>

    <div class="glass-card">
        <form action="{{ route('karyawan.store') }}" method="POST">
            @csrf
            <div class="flex-row">
                <div class="form-left">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                    <input type="text" name="jabatan" placeholder="Jabatan" required>
                    <div style="display: flex; gap: 10px;">
                        <select name="kerajinan" style="flex: 1;">
                            <option>Sangat Rajin</option>
                            <option>Cukup</option>
                            <option>Malas</option>
                        </select>
                        <input type="text" name="perilaku" placeholder="Perilaku" style="flex: 1;">
                    </div>
                    <textarea name="catatan" placeholder="Catatan..."></textarea>
                </div>

                <div class="form-right">
                    <video id="video" autoplay></video>
                    <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
                    <input type="hidden" name="foto_data" id="foto_data">
                    <div class="camera-controls">
                        <button type="button" class="btn btn-on" id="onBtn">ON</button>
                        <button type="button" class="btn btn-off" id="offBtn">OFF</button>
                    </div>
                    <button type="button" class="btn btn-snap" id="snap">📸 AMBIL FOTO</button>
                    <img id="preview" style="width:60px; height:60px; border-radius:50%; object-fit:cover; display:none; margin:10px auto; border:2px solid var(--success);">
                </div>
            </div>
            <button type="submit" class="btn btn-submit">SIMPAN DATA KARYAWAN</button>
        </form>
    </div>

    <div class="grid">
        @foreach($karyawan as $k)
        <div class="employee-card">
            <div class="action-btns">
                <button class="btn-icon btn-edit" onclick="openEditModal({{ $k }})">✎</button>
                <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Hapus?')">✕</button>
                </form>
            </div>

            <img src="{{ $k->foto ? asset('storage/'.$k->foto) : 'https://via.placeholder.com/100' }}" class="profile-img">
            <h3 style="margin:0;">{{ $k->nama }}</h3>
            <p style="color:var(--primary); font-weight:600; margin:5px 0;">{{ $k->jabatan }}</p>
            <div style="font-size:0.8rem; background:#f8fafc; padding:10px; border-radius:10px; margin-top:10px;">
                "{{ $k->catatan ?? 'Karyawan Teladan' }}"
            </div>
        </div>
        @endforeach
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h2 style="margin-top:0;">Edit Data</h2>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div style="display:flex; flex-direction:column; gap:12px;">
                <input type="text" name="nama" id="edit_nama" required>
                <input type="text" name="jabatan" id="edit_jabatan" required>
                <select name="kerajinan" id="edit_kerajinan">
                    <option>Sangat Rajin</option>
                    <option>Cukup</option>
                    <option>Malas</option>
                </select>
                <input type="text" name="perilaku" id="edit_perilaku">
                <textarea name="catatan" id="edit_catatan"></textarea>
                <div style="display:flex; gap:10px; margin-top:10px;">
                    <button type="submit" class="btn btn-on" style="flex:1;">Update</button>
                    <button type="button" class="btn btn-off" style="flex:1;" onclick="closeEditModal()">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Logika Kamera
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const fotoInput = document.getElementById('foto_data');
    let stream = null;

    async function startCam() {
        stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream;
    }
    function stopCam() {
        if(stream) stream.getTracks().forEach(t => t.stop());
        video.srcObject = null;
    }
    
    startCam();
    document.getElementById('onBtn').onclick = startCam;
    document.getElementById('offBtn').onclick = stopCam;

    document.getElementById('snap').onclick = () => {
        const ctx = canvas.getContext('2d');
        ctx.translate(320, 0); ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, 320, 240);
        fotoInput.value = canvas.toDataURL('image/png');
        document.getElementById('preview').src = fotoInput.value;
        document.getElementById('preview').style.display = 'block';
        ctx.setTransform(1,0,0,1,0,0);
    };

    // Logika Modal Edit
    function openEditModal(data) {
        document.getElementById('editModal').style.display = 'flex';
        document.getElementById('editForm').action = '/update/' + data.id;
        document.getElementById('edit_nama').value = data.nama;
        document.getElementById('edit_jabatan').value = data.jabatan;
        document.getElementById('edit_kerajinan').value = data.kerajinan;
        document.getElementById('edit_perilaku').value = data.perilaku || '';
        document.getElementById('edit_catatan').value = data.catatan || '';
    }
    function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }
</script>

</body>
</html>