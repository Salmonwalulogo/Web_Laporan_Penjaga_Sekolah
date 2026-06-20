// =====================================
// KONFIGURASI LOGIN
// =====================================

const ADMIN_USERNAME = "admin";
const ADMIN_PASSWORD = "admin123";

// =====================================
// LOGIN
// =====================================

function login(){

    const username =
        document.getElementById(
            "username"
        ).value;

    const password =
        document.getElementById(
            "password"
        ).value;

    if(
        username === ADMIN_USERNAME &&
        password === ADMIN_PASSWORD
    ){

        localStorage.setItem(
            "loginStatus",
            "true"
        );

        tampilkanDashboard();

    }else{

        alert(
            "Username atau Password Salah!"
        );

    }

}

// =====================================
// LOGOUT
// =====================================

function logout(){

    if(
        confirm(
            "Yakin ingin logout?"
        )
    ){

        localStorage.removeItem(
            "loginStatus"
        );

        location.reload();

    }

}

// =====================================
// AUTO LOGIN
// =====================================

window.onload = function(){

    if(
        localStorage.getItem(
            "loginStatus"
        ) === "true"
    ){

        tampilkanDashboard();

    }

}

// =====================================
// DASHBOARD
// =====================================

function tampilkanDashboard(){

    document.getElementById(
        "loginPage"
    ).style.display = "none";

    document.getElementById(
        "dashboardPage"
    ).style.display = "block";

    tampilkanData();

    updateStatistik();

}

// =====================================
// SIMPAN KEGIATAN
// =====================================

function simpanKegiatan(){

    const tanggal =
        document.getElementById(
            "tanggal"
        ).value;

    const jam =
        document.getElementById(
            "jam"
        ).value;

    const kegiatan =
        document.getElementById(
            "kegiatan"
        ).value;

    const keterangan =
        document.getElementById(
            "keterangan"
        ).value;

    const fotoInput =
        document.getElementById(
            "foto"
        );

    if(
        tanggal === "" ||
        kegiatan === ""
    ){

        alert(
            "Tanggal dan kegiatan wajib diisi"
        );

        return;

    }

    const reader =
        new FileReader();

    reader.onload = function(e){

        const dataBaru = {

            id: Date.now(),

            tanggal: tanggal,

            jam: jam,

            kegiatan: kegiatan,

            keterangan: keterangan,

            foto: e.target.result

        };

        simpanLocal(
            dataBaru
        );

    }

    if(
        fotoInput.files.length > 0
    ){

        reader.readAsDataURL(
            fotoInput.files[0]
        );

    }else{

        const dataBaru = {

            id: Date.now(),

            tanggal,

            jam,

            kegiatan,

            keterangan,

            foto:""

        };

        simpanLocal(
            dataBaru
        );

    }

}

// =====================================
// SIMPAN KE STORAGE
// =====================================

function simpanLocal(dataBaru){

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    data.push(
        dataBaru
    );

    localStorage.setItem(
        "kegiatan",
        JSON.stringify(data)
    );

    resetForm();

    tampilkanData();

    updateStatistik();

    alert(
        "Kegiatan berhasil disimpan"
    );

}

// =====================================
// RESET FORM
// =====================================

function resetForm(){

    document.getElementById(
        "tanggal"
    ).value = "";

    document.getElementById(
        "jam"
    ).value = "";

    document.getElementById(
        "kegiatan"
    ).value = "";

    document.getElementById(
        "keterangan"
    ).value = "";

    document.getElementById(
        "foto"
    ).value = "";

}

// =====================================
// TAMPILKAN DATA
// =====================================

function tampilkanData(){

    const tabel =
        document.getElementById(
            "tabelKegiatan"
        );

    tabel.innerHTML = "";

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    const filter =
        document.getElementById(
            "filterBulan"
        ).value;

    if(filter){

        data =
            data.filter(
                item =>
                item.tanggal.startsWith(
                    filter
                )
            );

    }

    let no = 1;

    data.forEach(item => {

        tabel.innerHTML += `

        <tr>

            <td>${no++}</td>

            <td>${item.tanggal}</td>

            <td>${item.jam}</td>

            <td>${item.kegiatan}</td>

            <td>${item.keterangan}</td>

            <td>

                ${
                    item.foto
                    ?
                    `<img src="${item.foto}"
                    class="foto-preview">`
                    :
                    '-'
                }

            </td>

            <td>

                <button
                class="btn btn-warning btn-sm"
                onclick="editData(${item.id})">

                Edit

                </button>

                <button
                class="btn btn-danger btn-sm"
                onclick="hapusData(${item.id})">

                Hapus

                </button>

            </td>

        </tr>

        `;

    });

}
// =====================================
// EDIT DATA
// =====================================

function editData(id){

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    let item =
        data.find(
            x => x.id === id
        );

    if(!item){
        return;
    }

    document.getElementById(
        "editId"
    ).value = item.id;

    document.getElementById(
        "editTanggal"
    ).value = item.tanggal;

    document.getElementById(
        "editJam"
    ).value = item.jam;

    document.getElementById(
        "editKegiatan"
    ).value = item.kegiatan;

    document.getElementById(
        "editKeterangan"
    ).value = item.keterangan;

    let modal =
        new bootstrap.Modal(
            document.getElementById(
                "editModal"
            )
        );

    modal.show();

}

// =====================================
// UPDATE DATA
// =====================================

function updateKegiatan(){

    let id =
        Number(
            document.getElementById(
                "editId"
            ).value
        );

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    let index =
        data.findIndex(
            item => item.id === id
        );

    if(index === -1){
        return;
    }

    data[index].tanggal =
        document.getElementById(
            "editTanggal"
        ).value;

    data[index].jam =
        document.getElementById(
            "editJam"
        ).value;

    data[index].kegiatan =
        document.getElementById(
            "editKegiatan"
        ).value;

    data[index].keterangan =
        document.getElementById(
            "editKeterangan"
        ).value;

    localStorage.setItem(
        "kegiatan",
        JSON.stringify(data)
    );

    tampilkanData();

    updateStatistik();

    alert(
        "Data berhasil diperbarui"
    );

    bootstrap.Modal.getInstance(
        document.getElementById(
            "editModal"
        )
    ).hide();

}

// =====================================
// HAPUS DATA
// =====================================

function hapusData(id){

    if(
        !confirm(
            "Yakin ingin menghapus data ini?"
        )
    ){
        return;
    }

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    data =
        data.filter(
            item => item.id !== id
        );

    localStorage.setItem(
        "kegiatan",
        JSON.stringify(data)
    );

    tampilkanData();

    updateStatistik();

}

// =====================================
// UPDATE STATISTIK
// =====================================

function updateStatistik(){

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    document.getElementById(
        "totalKegiatan"
    ).innerText =
        data.length;

    let totalFoto =
        data.filter(
            item =>
            item.foto &&
            item.foto !== ""
        ).length;

    document.getElementById(
        "totalFoto"
    ).innerText =
        totalFoto;

    let bulan =
        new Date().toLocaleDateString(
            "id-ID",
            {
                month:"long",
                year:"numeric"
            }
        );

    document.getElementById(
        "bulanAktif"
    ).innerText =
        bulan;

}

// =====================================
// BACKUP JSON
// =====================================

function backupData(){

    let data =
        localStorage.getItem(
            "kegiatan"
        );

    if(!data){

        alert(
            "Belum ada data"
        );

        return;

    }

    let blob =
        new Blob(
            [data],
            {
                type:
                "application/json"
            }
        );

    let url =
        URL.createObjectURL(
            blob
        );

    let a =
        document.createElement(
            "a"
        );

    a.href = url;

    a.download =
        "backup-kegiatan.json";

    a.click();

}

// =====================================
// RESTORE JSON
// =====================================

function restoreBackup(){

    let file =
        document.getElementById(
            "restoreFile"
        ).files[0];

    if(!file){

        alert(
            "Pilih file backup terlebih dahulu"
        );

        return;

    }

    let reader =
        new FileReader();

    reader.onload =
        function(e){

        localStorage.setItem(
            "kegiatan",
            e.target.result
        );

        tampilkanData();

        updateStatistik();

        alert(
            "Restore berhasil"
        );

    };

    reader.readAsText(file);

}

// =====================================
// CETAK LAPORAN
// =====================================

function cetakLaporan(){

    generateLaporan();

    window.print();

}

// =====================================
// GENERATE LAPORAN
// =====================================

function generateLaporan(){

    let data =
        JSON.parse(
            localStorage.getItem(
                "kegiatan"
            )
        ) || [];

    let filter =
        document.getElementById(
            "filterBulan"
        ).value;

    if(filter){

        data =
            data.filter(
                item =>
                item.tanggal.startsWith(
                    filter
                )
            );

    }

    let isi =
        document.getElementById(
            "isiLaporan"
        );

    if(data.length === 0){

        isi.innerHTML =
            "<p>Tidak ada data pada bulan ini.</p>";

        return;

    }

    let html = `

    <table
    class="table table-bordered">

    <tr>

        <th>No</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Kegiatan</th>

    </tr>

    `;

    data.forEach(
        (item,index)=>{

        html += `

        <tr>

            <td>
            ${index+1}
            </td>

            <td>
            ${item.tanggal}
            </td>

            <td>
            ${item.jam}
            </td>

            <td>
            ${item.kegiatan}
            </td>

        </tr>

        `;

    });

    html +=
        "</table>";

    isi.innerHTML =
        html;

    document.getElementById(
        "laporanBulan"
    ).innerText =
        filter || "Semua Data";

}

// =====================================
// GENERATE SAAT FILTER
// =====================================

document.addEventListener(
    "DOMContentLoaded",
    function(){

        let filter =
            document.getElementById(
                "filterBulan"
            );

        if(filter){

            filter.addEventListener(
                "change",
                function(){

                    tampilkanData();

                    generateLaporan();

                }
            );

        }

    }
);

