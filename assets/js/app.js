(function () {
  "use strict";

  var modalElement = document.getElementById("appFormModal");
  var modalFrame = document.getElementById("appFormFrame");
  var modalTitle = document.getElementById("appFormModalTitle");
  var modalInstance = null;
  var themePaths = [
    "assets/vendor/bootstrap/css/bootstrap.min.css",
    "assets/vendor/bootstrap-icons/bootstrap-icons.min.css",
    "assets/css/app.css",
    "assets/css/legacy-module.css"
  ];
  var moduleLabels = {
    "admin_application.php": "Aplikasi",
    "admin_client.php": "Mitra",
    "admin_company.php": "Perusahaan",
    "admin_menu.php": "Administrasi",
    "admin_module.php": "Modul",
    "admin_module_access.php": "Akses Modul",
    "admin_pangkat.php": "Pangkat",
    "admin_project.php": "Skema",
    "admin_religion.php": "Agama",
    "admin_sex.php": "Jenis Kelamin",
    "admin_user.php": "Pengguna",
    "admin_user_group.php": "Grup Pengguna",
    "create_user_dosen_login.php": "Akun Dosen",
    "dosen.php": "Dosen",
    "fakultas.php": "Fakultas",
    "jenjang_studi.php": "Jenjang Studi",
    "luaran.php": "Luaran",
    "ppm.php": "Usulan",
    "ppm_assign_reviewer.php": "Proposal",
    "ppm_doc.php": "Dokumen",
    "ppm_mitra.php": "Mitra",
    "ppm_report.php": "Laporan",
    "ppm_review.php": "Review",
    "prasyarat.php": "Prasyarat",
    "prodi.php": "Program Studi",
    "user_role.php": "Peran Pengguna"
  };
  var legacyPageMeta = {
    "admin_application.php": { title: "Aplikasi", subtitle: "Kelola identitas dan konfigurasi aplikasi.", icon: "bi-window-stack" },
    "admin_client.php": { title: "Mitra", subtitle: "Kelola data mitra proyek.", icon: "bi-briefcase" },
    "admin_company.php": { title: "Perusahaan", subtitle: "Kelola data perusahaan mitra.", icon: "bi-building" },
    "admin_module.php": { title: "Modul", subtitle: "Kelola modul aplikasi.", icon: "bi-boxes" },
    "admin_module_access.php": { title: "Akses Modul", subtitle: "Kelola hak akses modul.", icon: "bi-shield-lock" },
    "admin_pangkat.php": { title: "Pangkat Akademik", subtitle: "Kelola data pangkat akademik.", icon: "bi-award" },
    "admin_project.php": { title: "Skema", subtitle: "Kelola skema penelitian dan pengabdian.", icon: "bi-diagram-3" },
    "admin_religion.php": { title: "Agama", subtitle: "Kelola data agama.", icon: "bi-book" },
    "admin_sex.php": { title: "Jenis Kelamin", subtitle: "Kelola data jenis kelamin.", icon: "bi-gender-ambiguous" },
    "admin_user.php": { title: "Pengguna", subtitle: "Kelola akun dan hak akses pengguna.", icon: "bi-person-gear" },
    "admin_user_group.php": { title: "Grup Pengguna", subtitle: "Kelola grup pengguna.", icon: "bi-people" },
    "about_program.php": { title: "Tentang Aplikasi", subtitle: "Informasi aplikasi dan akun pengguna.", icon: "bi-info-circle" },
    "create_user_dosen_login.php": { title: "Akun Dosen", subtitle: "Buat akun login untuk dosen.", icon: "bi-person-plus" },
    "dosen.php": { title: "Dosen", subtitle: "Kelola profil, jabatan, dan data dosen.", icon: "bi-person-badge" },
    "fakultas.php": { title: "Fakultas", subtitle: "Kelola data fakultas.", icon: "bi-buildings" },
    "jenjang_studi.php": { title: "Jenjang Studi", subtitle: "Kelola data jenjang pendidikan.", icon: "bi-layers" },
    "luaran.php": { title: "Luaran", subtitle: "Kelola luaran penelitian dan pengabdian.", icon: "bi-file-earmark-bar-graph" },
    "ppm_assign_reviewer.php": { title: "Proposal", subtitle: "Penetapan reviewer dan status proposal.", icon: "bi-clipboard-check" },
    "ppm_doc.php": { title: "Dokumen Usulan", subtitle: "Kelola dokumen pendukung usulan.", icon: "bi-folder-symlink" },
    "ppm_member.php": { title: "Anggota Usulan", subtitle: "Kelola anggota tim usulan.", icon: "bi-person-plus" },
    "ppm_mitra.php": { title: "Mitra Usulan", subtitle: "Kelola mitra kerja sama usulan.", icon: "bi-handshake" },
    "ppm_report.php": { title: "Laporan", subtitle: "Lihat dan unduh laporan kegiatan.", icon: "bi-bar-chart" },
    "ppm_review.php": { title: "Review", subtitle: "Kelola penugasan dan hasil review.", icon: "bi-search" },
    "ppm_view.php": { title: "Detail Usulan", subtitle: "Lihat detail usulan penelitian.", icon: "bi-file-earmark-text" },
    "prasyarat.php": { title: "Prasyarat", subtitle: "Kelola persyaratan skema.", icon: "bi-list-check" },
    "prodi.php": { title: "Program Studi", subtitle: "Kelola data program studi.", icon: "bi-mortarboard" },
    "uni_admin.php": { title: "Universitas", subtitle: "Kelola data universitas.", icon: "bi-bank" },
    "user_role.php": { title: "Peran Pengguna", subtitle: "Kelola peran dan akses pengguna.", icon: "bi-person-badge" }
  };
  var actionLabels = {
    add: "Tambah",
    addoc: "Tambah Dokumen",
    assign_reviewer: "Penetapan Reviewer",
    change_pasword: "Ubah Password",
    delete: "Hapus",
    draft_status: "Status Draft",
    edit: "Edit",
    end: "Akhiri",
    review_status: "Status Review",
    viewdetail: "Detail"
  };

  function getModal() {
    if (!modalElement || typeof bootstrap === "undefined") {
      return null;
    }

    modalInstance = modalInstance || bootstrap.Modal.getOrCreateInstance(modalElement);
    return modalInstance;
  }

  function getMainFrame() {
    return document.querySelector("[data-app-main]");
  }

  function absoluteUrl(url) {
    if (!url) {
      return "";
    }

    try {
      return new URL(url, window.location.href).href;
    } catch (error) {
      return url;
    }
  }

  function titleForUrl(url) {
    var parsed;
    var file;
    var proc;
    var moduleName;

    try {
      parsed = new URL(url, window.location.href);
      file = parsed.pathname.split("/").pop().toLowerCase();
      proc = parsed.searchParams.get("proc") || "";
    } catch (error) {
      return "Form Data";
    }

    moduleName = moduleLabels[file];

    if (!moduleName) {
      moduleName = file.replace(/\.php$/i, "").replace(/_/g, " ");
      moduleName = moduleName.replace(/\b\w/g, function (character) {
        return character.toUpperCase();
      });
    }

    if (proc) {
      var action = actionLabels[proc];

      if (!action) {
        action = proc.replace(/_/g, " ").replace(/\b\w/g, function (character) {
          return character.toUpperCase();
        });
      }

      return action + " " + moduleName;
    }

    return moduleName || "Form Data";
  }

  function titleForForm(form) {
    var action;
    var base;
    var procField;
    var proc;
    var parsed;

    if (!form) {
      return "Form Data";
    }

    action = form.getAttribute("action") || "";
    base = form.ownerDocument && form.ownerDocument.location ? form.ownerDocument.location.href : window.location.href;
    procField = form.querySelector('input[name="proc"]');
    proc = procField ? procField.value : "";

    try {
      parsed = new URL(action || base, base);

      if (proc) {
        parsed.searchParams.set("proc", proc);
      }

      return titleForUrl(parsed.href);
    } catch (error) {
      return "Form Data";
    }
  }

  function legacySourceFile(source) {
    try {
      return new URL(source, window.location.href).pathname.split("/").pop().toLowerCase();
    } catch (error) {
      return "";
    }
  }

  function legacyPageInfo(source, fallbackTitle, fallbackSubtitle, fallbackIcon) {
    var meta = legacyPageMeta[legacySourceFile(source)];

    if (meta) {
      return {
        title: meta.title || fallbackTitle,
        subtitle: meta.subtitle || fallbackSubtitle,
        icon: meta.icon || fallbackIcon
      };
    }

    return {
      title: fallbackTitle,
      subtitle: fallbackSubtitle,
      icon: fallbackIcon
    };
  }

  function injectTheme(doc) {
    var head = doc.head || doc.getElementsByTagName("head")[0];

    if (!head) {
      return;
    }

    themePaths.forEach(function (path) {
      var href = absoluteUrl(path) + "?v=20261205-14";
      var exists = Array.prototype.some.call(doc.querySelectorAll('link[rel="stylesheet"]'), function (link) {
        return link.href === href;
      });

      if (exists) {
        return;
      }

      var link = doc.createElement("link");
      link.rel = "stylesheet";
      link.href = href;
      link.setAttribute("data-app-legacy-theme", "true");
      head.appendChild(link);
    });
  }

  function addLegacyHeading(frame, doc) {
    var source = frame.getAttribute("src") || frame.src;
    var parsed;
    var pageInfo = legacyPageInfo(
      source,
      frame.getAttribute("data-page-title") || "",
      frame.getAttribute("data-page-subtitle") || "",
      frame.getAttribute("data-page-icon") || "bi-grid"
    );
    var title = pageInfo.title;
    var subtitle = pageInfo.subtitle;
    var icon = pageInfo.icon;

    if (!title || !doc.body) {
      return null;
    }

    if (doc.querySelector(".legacy-page-heading, .module-wrap, .home-wrap, .login-shell")) {
      return null;
    }

    try {
      parsed = new URL(source, window.location.href);

      if (parsed.searchParams.get("proc")) {
        return null;
      }

      if (!/\.php$/i.test(parsed.pathname)) {
        return null;
      }
    } catch (error) {
      return null;
    }

    var heading = doc.createElement("div");
    var copy = doc.createElement("div");
    var eyebrow = doc.createElement("div");
    var eyebrowIcon = doc.createElement("i");
    var eyebrowText = doc.createElement("span");
    var titleElement = doc.createElement("h1");
    var subtitleElement = doc.createElement("p");
    var actions = doc.createElement("div");

    heading.className = "page-heading legacy-page-heading";
    heading.setAttribute("data-page-title", title);
    heading.setAttribute("data-page-subtitle", subtitle);
    heading.setAttribute("data-page-icon", icon);
    copy.className = "page-heading__copy";
    eyebrow.className = "eyebrow";
    eyebrowIcon.className = "bi " + icon;
    eyebrowText.textContent = title;
    titleElement.className = "page-title";
    titleElement.textContent = title;
    subtitleElement.className = "page-subtitle";
    actions.className = "page-actions legacy-page-actions";

    eyebrow.appendChild(eyebrowIcon);
    eyebrow.appendChild(eyebrowText);
    copy.appendChild(eyebrow);
    copy.appendChild(titleElement);

    if (subtitle) {
      subtitleElement.textContent = subtitle;
      copy.appendChild(subtitleElement);
    }

    heading.appendChild(copy);
    heading.appendChild(actions);
    doc.body.insertBefore(heading, doc.body.firstChild);

    return heading;
  }

  function legacyTitleNoun(title) {
    var value = (title || "").toLowerCase();

    if (/program studi|prodi/.test(value)) return "program studi";
    if (/jenjang/.test(value)) return "jenjang";
    if (/pengguna|user/.test(value)) return "pengguna";
    if (/grup|group/.test(value)) return "grup";
    if (/peran|role/.test(value)) return "peran";
    if (/akses modul|module access/.test(value)) return "akses modul";
    if (/modul|module/.test(value)) return "modul";
    if (/aplikasi|application/.test(value)) return "aplikasi";
    if (/perusahaan|company/.test(value)) return "perusahaan";
    if (/mitra|client/.test(value)) return "mitra";
    if (/anggota|member/.test(value)) return "anggota";
    if (/dokumen|document|doc/.test(value)) return "dokumen";
    if (/luaran/.test(value)) return "luaran";
    if (/pra-?syarat/.test(value)) return "prasyarat";
    if (/dosen/.test(value)) return "dosen";
    if (/skema/.test(value)) return "skema";
    if (/proposal/.test(value)) return "proposal";
    if (/review/.test(value)) return "review";
    if (/laporan/.test(value)) return "laporan";

    return "data";
  }

  function legacySearchPlaceholder(title) {
    var value = (title || "").toLowerCase();

    if (/program studi|prodi/.test(value)) return "Cari program studi";
    if (/pengguna|user/.test(value)) return "Cari nama atau user ID";
    if (/fakultas/.test(value)) return "Cari fakultas";
    if (/universitas/.test(value)) return "Cari universitas";
    if (/mitra|client/.test(value)) return "Cari mitra";
    if (/anggota|member/.test(value)) return "Cari anggota";
    if (/dokumen|document|doc/.test(value)) return "Cari dokumen";
    if (/luaran/.test(value)) return "Cari luaran";
    if (/pra-?syarat/.test(value)) return "Cari prasyarat";
    if (/dosen/.test(value)) return "Cari nama atau NIDN";
    if (/skema/.test(value)) return "Cari judul skema";
    if (/proposal/.test(value)) return "Cari ketua atau judul";
    if (/review/.test(value)) return "Cari proposal atau reviewer";
    if (/laporan/.test(value)) return "Cari ketua atau judul";

    return "Cari data";
  }

  function legacyActionInfo(label) {
    var value = (label || "").toLowerCase();

    if (/back|kembali/.test(value)) {
      return { icon: "bi-arrow-left", label: "Kembali", group: 0, className: "btn btn-light btn-icon" };
    }

    if (/reviewed/.test(value)) {
      return { icon: "bi-check2-circle", label: "Reviewed", group: 1, className: "btn btn-primary btn-icon" };
    }

    if (/penetapan/.test(value)) {
      return { icon: "bi-check2-square", label: "Penetapan", group: 2, className: "btn btn-light btn-icon" };
    }

    if (/add|tambah/.test(value)) {
      return { icon: "bi-plus-lg", label: "Tambah", group: 1, className: "btn btn-primary btn-icon" };
    }

    if (/daftar/.test(value)) {
      return { icon: "bi-file-earmark-plus", label: "Daftar", group: 1, className: "btn btn-primary btn-icon" };
    }

    if (/excel/.test(value)) {
      return { icon: "bi-file-earmark-excel", label: "Excel", group: 2, className: "btn btn-light btn-icon" };
    }

    if (/pdf/.test(value)) {
      return { icon: "bi-file-earmark-pdf", label: "Pdf", group: 2, className: "btn btn-light btn-icon" };
    }

    return { icon: "bi-box-arrow-up-right", label: label, group: 2, className: "btn btn-light btn-icon" };
  }

  function collectLegacyHeaderActions(doc, heading) {
    var actions = heading.querySelector(".legacy-page-actions");
    var searchInput = doc.querySelector('input[name="kyw"]:not([type="hidden"])');
    var boundary = searchInput ? searchInput.closest("table") : doc.querySelector('table[border="1"]');
    var collected = [];

    if (!actions || !boundary) {
      return;
    }

    Array.prototype.forEach.call(doc.querySelectorAll("a"), function (link) {
      if (boundary && !(boundary.compareDocumentPosition(link) & Node.DOCUMENT_POSITION_PRECEDING)) {
        return;
      }

      var image = link.querySelector("img");
      var source = image ? (image.getAttribute("src") || "") : "";
      var text = link.textContent.replace(/\s+/g, " ").trim();
      var label = "";

      if (/new_circle_icon/i.test(source)) {
        label = "Tambah";
      } else if (/news-back-icon/i.test(source)) {
        label = "Kembali";
      } else if (/bluebuttondaftar/i.test(source)) {
        label = "Daftar";
      } else if (/^(tambah|add|kembali|back|daftar)$/i.test(text)) {
        label = text;
      }

      if (!label) {
        return;
      }

      var info = legacyActionInfo(label);
      setLegacyLink(doc, link, info.icon, info.label, info.className);
      collected.push({ element: link, group: info.group });
    });

    Array.prototype.forEach.call(doc.querySelectorAll("form"), function (form) {
      if (boundary && !(boundary.compareDocumentPosition(form) & Node.DOCUMENT_POSITION_PRECEDING)) {
        return;
      }

      if (form.querySelector('input[name="kyw"]:not([type="hidden"])')) {
        return;
      }

      var submit = form.querySelector('input[type="submit"], button[type="submit"]');
      var value = submit ? (submit.value || submit.textContent || "").trim() : "";

      if (!/back|kembali|add|tambah|reviewed|penetapan|excel|pdf|daftar/i.test(value)) {
        return;
      }

      var info = legacyActionInfo(value);
      var button = doc.createElement("button");
      button.type = "submit";
      button.className = info.className;
      button.innerHTML = '<i class="bi ' + info.icon + '"></i> ' + info.label;

      if (submit.name) {
        button.name = submit.name;
      }

      if (submit.value) {
        button.value = submit.value;
      }

      submit.parentNode.replaceChild(button, submit);
      form.classList.add("legacy-header-form");
      collected.push({ element: form, group: info.group });
    });

    collected.sort(function (first, second) {
      return first.group - second.group;
    });

    collected.forEach(function (item) {
      actions.appendChild(item.element);
    });

    if (!collected.length) {
      actions.remove();
    }
  }

  function enhanceLegacyToolbar(doc, title) {
    var searchInput = doc.querySelector('input[name="kyw"]:not([type="hidden"])');
    var searchForm = searchInput ? searchInput.closest("form") : null;
    var toolbarTable = searchForm ? searchForm.closest("table") : null;

    if (!toolbarTable) {
      return;
    }

    var fontWrapper = searchForm.querySelector("font");

    if (fontWrapper) {
      while (fontWrapper.firstChild) {
        searchForm.insertBefore(fontWrapper.firstChild, fontWrapper);
      }

      fontWrapper.remove();
    }

    Array.prototype.slice.call(searchForm.childNodes).forEach(function (node) {
      if (node.nodeType === 3 && (/keyword/i.test(node.nodeValue) || !node.nodeValue.replace(/[\s\u00a0]/g, ""))) {
        node.remove();
      }
    });

    var pagingFont = null;
    var pagingText = "";
    var prevForm = null;
    var nextForm = null;

    Array.prototype.forEach.call(toolbarTable.querySelectorAll("font"), function (font) {
      if (!pagingFont && /\d+\s*[-–]\s*\d+\s*(?:from|dari)\s*\d+/i.test(font.textContent)) {
        pagingFont = font;
        pagingText = font.textContent.replace(/\s+/g, " ").trim();
      }
    });

    Array.prototype.forEach.call(toolbarTable.querySelectorAll("form"), function (form) {
      if (form === searchForm) {
        return;
      }

      var submit = form.querySelector('input[type="submit"]');
      var value = submit ? (submit.value || "").trim() : "";

      if (value === "<") {
        prevForm = form;
      } else if (value === ">") {
        nextForm = form;
      }
    });

    var card = doc.createElement("div");
    var meta = doc.createElement("div");
    var metaIcon = doc.createElement("i");
    var metaText = doc.createElement("span");

    card.className = "toolbar-card surface-card legacy-toolbar-card";
    meta.className = "toolbar-meta legacy-toolbar-meta";
    metaIcon.className = "bi bi-list-ul";
    searchForm.classList.add("toolbar-form");

    searchInput.classList.add("form-control");
    searchInput.setAttribute("type", "search");
    searchInput.setAttribute("placeholder", legacySearchPlaceholder(title));
    searchInput.removeAttribute("size");

    var select = searchForm.querySelector("select");

    if (select) {
      select.classList.add("form-select");
    }

    var searchSubmit = searchForm.querySelector('input[type="submit"]');

    if (searchSubmit) {
      var searchButton = doc.createElement("button");
      searchButton.type = "submit";
      searchButton.className = "btn btn-primary btn-icon";
      searchButton.innerHTML = '<i class="bi bi-search"></i> Cari';

      if (searchSubmit.name) {
        searchButton.name = searchSubmit.name;
      }

      if (searchSubmit.value) {
        searchButton.value = searchSubmit.value;
      }

      searchSubmit.parentNode.replaceChild(searchButton, searchSubmit);
    }

    var match = pagingText.match(/(\d+)\s*[-–]\s*(\d+)\s*(?:from|dari)\s*(\d+)/i);

    if (match) {
      metaText.textContent = match[1] + "–" + match[2] + " dari " + match[3] + " " + legacyTitleNoun(title);
    } else if (pagingText) {
      metaText.textContent = pagingText;
    }

    meta.appendChild(metaIcon);

    if (metaText.textContent) {
      meta.appendChild(metaText);
    }

    if (prevForm || nextForm) {
      var pager = doc.createElement("div");
      pager.className = "legacy-toolbar-pager";

      [prevForm, nextForm].forEach(function (form) {
        if (!form) {
          return;
        }

        var submit = form.querySelector('input[type="submit"]');
        var isNext = form === nextForm;
        var button = doc.createElement("button");
        button.type = "submit";
        button.className = "legacy-pager-button";
        button.title = isNext ? "Halaman berikutnya" : "Halaman sebelumnya";
        button.innerHTML = '<i class="bi ' + (isNext ? "bi-chevron-right" : "bi-chevron-left") + '"></i>';

        if (submit && submit.name) {
          button.name = submit.name;
        }

        if (submit && submit.value) {
          button.value = submit.value;
        }

        if (submit) {
          submit.parentNode.replaceChild(button, submit);
        }

        pager.appendChild(form);
      });

      meta.appendChild(pager);
    }

    card.appendChild(searchForm);
    card.appendChild(meta);
    toolbarTable.parentNode.insertBefore(card, toolbarTable);
    toolbarTable.remove();
  }

  function cleanupLegacyHeader(doc) {
    var boundary = doc.querySelector(".legacy-toolbar-card, .legacy-data-table, table[border=\"1\"]");

    if (!boundary) {
      return;
    }

    function isBeforeBoundary(element) {
      return element !== boundary && (boundary.compareDocumentPosition(element) & Node.DOCUMENT_POSITION_PRECEDING);
    }

    Array.prototype.forEach.call(doc.querySelectorAll('font[style*="display: none"]'), function (font) {
      if (isBeforeBoundary(font)) {
        font.remove();
      }
    });

    Array.prototype.forEach.call(doc.querySelectorAll("table"), function (table) {
      if (!isBeforeBoundary(table) || table.classList.contains("legacy-data-table") || table.closest(".legacy-data-table")) {
        return;
      }

      if (!table.querySelector("form, input, select, textarea, a, img, button")) {
        table.remove();
      }
    });

    Array.prototype.forEach.call(doc.querySelectorAll("font"), function (font) {
      if (!isBeforeBoundary(font) || font.querySelector("form, input, select, textarea, a, img, button, table")) {
        return;
      }

      if (!font.textContent.replace(/\s+/g, " ").trim()) {
        font.remove();
      }
    });

    Array.prototype.forEach.call(doc.querySelectorAll("br"), function (br) {
      var next = br.nextElementSibling;

      if (next && (next.classList.contains("legacy-toolbar-card") || next.classList.contains("table-card"))) {
        br.remove();
      }
    });
  }

  function setLegacyLink(doc, link, icon, label, className) {
    if (!link) {
      return;
    }

    while (link.firstChild) {
      link.removeChild(link.firstChild);
    }

    var iconElement = doc.createElement("i");
    iconElement.className = "bi " + icon;
    link.appendChild(iconElement);

    if (label) {
      link.appendChild(doc.createTextNode(" " + label));
    }

    if (className) {
      className.split(/\s+/).forEach(function (name) {
        if (name) {
          link.classList.add(name);
        }
      });
    }
  }

  function legacyFileExtension(href, text) {
    var match = (href || "").match(/\.([a-z0-9]+)(?:[?#]|$)/i);

    if (match) {
      return match[1].toLowerCase();
    }

    match = (text || "").match(/\b(pdf|docx?|xlsx?|pptx?|jpe?g|png|gif|mp3)\b/i);
    return match ? match[1].toLowerCase() : "";
  }

  function legacyImageDescriptor(source, href, text) {
    var src = (source || "").toLowerCase();
    var ext = legacyFileExtension(href, text);

    if (/photo_dosen|photo_not_available|ypkp|cropped-lppm|rgn_logo|logo/i.test(src)) {
      return null;
    }

    if (/lock_key|key_icon/i.test(src)) {
      return { icon: "bi-key", label: text || "Change Password", className: "action-link" };
    }

    if (/user3/i.test(src)) {
      return { icon: "bi-person-plus", label: text || "Create UserID", className: "action-link" };
    }

    if (/new_circle_icon/i.test(src)) {
      return { icon: "bi-plus-lg", label: "Tambah", className: "legacy-action-link legacy-action-link--primary" };
    }

    if (/news-back-icon/i.test(src)) {
      return { icon: "bi-arrow-left", label: "Kembali", className: "legacy-action-link" };
    }

    if (/upload-button/i.test(src)) {
      return { icon: "bi-cloud-arrow-up", label: "Upload", className: "legacy-action-link legacy-upload-link" };
    }

    if (/bluebuttondaftar/i.test(src)) {
      return { icon: "bi-file-earmark-plus", label: "Daftar", className: "action-link" };
    }

    if (/verification/i.test(src)) {
      return { icon: "bi-patch-check", label: text || "Verifikasi", className: "action-link action-link--success" };
    }

    if (/skicon/i.test(src)) {
      return { icon: "bi-file-earmark-text", label: "SK", className: "doc-link" };
    }

    if (/report\.png/i.test(src)) {
      return { icon: "bi-file-earmark-bar-graph", label: "RPT", className: "doc-link" };
    }

    if (/jurnal/i.test(src)) {
      return { icon: "bi-journal-text", label: "Jurnal", className: "doc-link" };
    }

    if (/prosiding/i.test(src)) {
      return { icon: "bi-journals", label: "Prosiding", className: "doc-link" };
    }

    if (/hki|paten/i.test(src)) {
      return { icon: "bi-award", label: "HKI", className: "doc-link" };
    }

    if (/buku/i.test(src)) {
      return { icon: "bi-book", label: "Buku", className: "doc-link" };
    }

    if (/attachment-icon/i.test(src)) {
      return { icon: "bi-paperclip", label: ext ? ext.toUpperCase() : "Lampiran", className: "doc-link" };
    }

    if (ext === "pdf" || /icon_pdf|iconpdf/i.test(src)) {
      return { icon: "bi-file-earmark-pdf", label: "PDF", className: "doc-link" };
    }

    if (ext === "doc" || ext === "docx" || /icon_word|word/i.test(src)) {
      return { icon: "bi-file-earmark-word", label: ext ? ext.toUpperCase() : "DOC", className: "doc-link" };
    }

    if (ext === "xls" || ext === "xlsx" || /excel|xls/i.test(src)) {
      return { icon: "bi-file-earmark-excel", label: ext ? ext.toUpperCase() : "XLS", className: "doc-link" };
    }

    if (ext === "ppt" || ext === "pptx") {
      return { icon: "bi-file-earmark-slides", label: ext.toUpperCase(), className: "doc-link" };
    }

    if (/icon-image|image-128/i.test(src) || /^(jpg|jpeg|png|gif)$/.test(ext)) {
      return { icon: "bi-file-earmark-image", label: ext ? ext.toUpperCase() : "IMG", className: "doc-link" };
    }

    if (/icon_mp3|mp3/i.test(src) || ext === "mp3") {
      return { icon: "bi-file-earmark-music", label: "MP3", className: "doc-link" };
    }

    return null;
  }

  function decorateLegacyActions(doc) {
    Array.prototype.forEach.call(doc.querySelectorAll("a img"), function (image) {
      var link = image.closest("a");

      if (!link) {
        return;
      }

      var descriptor = legacyImageDescriptor(
        image.getAttribute("src") || "",
        link.getAttribute("href") || "",
        link.textContent.replace(/\s+/g, " ").trim()
      );

      if (descriptor) {
        setLegacyLink(doc, link, descriptor.icon, descriptor.label, descriptor.className);
      }
    });
  }

  function decorateActionLinks(doc) {
    Array.prototype.forEach.call(doc.querySelectorAll("a"), function (link) {
      if (link.querySelector("img") || link.classList.contains("doc-link") ||
          link.classList.contains("action-link") || link.classList.contains("legacy-action-link")) {
        return;
      }

      var text = link.textContent.replace(/\s+/g, " ").trim();
      var lower = text.toLowerCase();
      var descriptor = null;

      if (lower === "edit") {
        descriptor = { icon: "bi-pencil", label: text, className: "action-link" };
      } else if (lower === "view") {
        descriptor = { icon: "bi-eye", label: text, className: "action-link" };
      } else if (lower === "delete") {
        descriptor = { icon: "bi-trash", label: text, className: "action-link action-link--danger" };
      } else if (lower === "review") {
        descriptor = { icon: "bi-search", label: text, className: "action-link" };
      } else if (lower === "end") {
        descriptor = { icon: "bi-x-circle", label: text, className: "action-link action-link--danger" };
      } else if (lower === "verify") {
        descriptor = { icon: "bi-patch-check", label: text, className: "action-link action-link--success" };
      } else if (lower === "change password") {
        descriptor = { icon: "bi-key", label: text, className: "action-link" };
      } else if (lower === "create userid") {
        descriptor = { icon: "bi-person-plus", label: text, className: "action-link" };
      } else if (lower === "add reviewer") {
        descriptor = { icon: "bi-person-plus", label: text, className: "action-link" };
      } else if (lower === "send to draft") {
        descriptor = { icon: "bi-send", label: text, className: "action-link action-link--success" };
      }

      if (descriptor) {
        setLegacyLink(doc, link, descriptor.icon, descriptor.label, descriptor.className);
      }
    });
  }

  function removeLegacyHover(doc) {
    Array.prototype.forEach.call(doc.querySelectorAll("[onmouseover], [onmouseout]"), function (element) {
      element.removeAttribute("onmouseover");
      element.removeAttribute("onmouseout");
    });

    Array.prototype.forEach.call(doc.querySelectorAll("tr[bgcolor]"), function (row) {
      row.removeAttribute("bgcolor");
    });
  }

  function statusKeyFor(text) {
    var value = text.toLowerCase().replace(/[_-]+/g, " ").replace(/\s+/g, " ");

    if (/\b(not pass|rejected|tolak|ditolak)\b/.test(value)) {
      return "not-pass";
    }

    if (/\b(completed|selesai)\b/.test(value)) {
      return "completed";
    }

    if (/\b(kickoff)\b/.test(value)) {
      return "kickoff";
    }

    if (/\b(accepted|diterima|terima)\b/.test(value)) {
      return "accepted";
    }

    if (/\b(report|laporan)\b/.test(value)) {
      return "report";
    }

    if (/\bend review\b/.test(value) || /\bend\b/.test(value)) {
      return "end-review";
    }

    if (/\b(review|assign|process|proses)\b/.test(value)) {
      return "review";
    }

    if (/\b(terkirim|sent)\b/.test(value)) {
      return "terkirim";
    }

    if (/\bdraft\b/.test(value)) {
      return "draft";
    }

    return "";
  }

  function compactPrasyaratCell(doc, cell) {
    var anchor = cell.querySelector("a");

    if (!anchor) {
      return;
    }

    var rawText = (cell.innerText || cell.textContent).replace(/\s+/g, " ").trim();
    var upper = rawText.toUpperCase();
    var statusIndex = upper.indexOf("STATUS");
    var jafung = rawText;
    var status = "";

    if (statusIndex >= 0) {
      jafung = rawText.slice(0, statusIndex).replace(/^JAFUNG\s*/i, "").trim();
      status = rawText.slice(statusIndex + 6).trim();
    }

    if (!jafung && !status) {
      return;
    }

    var summary = doc.createElement("div");
    summary.className = "prasyarat-summary";

    if (jafung) {
      var jafungLine = doc.createElement("div");
      var jafungLabel = doc.createElement("strong");
      jafungLine.className = "cell-subtitle prasyarat-line";
      jafungLine.title = jafung;
      jafungLabel.textContent = "Jafung:";
      jafungLine.appendChild(jafungLabel);
      jafungLine.appendChild(doc.createTextNode(" " + jafung));
      summary.appendChild(jafungLine);
    }

    if (status) {
      var statusLine = doc.createElement("div");
      var statusLabel = doc.createElement("strong");
      statusLine.className = "cell-subtitle prasyarat-line";
      statusLine.title = status;
      statusLabel.textContent = "Status:";
      statusLine.appendChild(statusLabel);
      statusLine.appendChild(doc.createTextNode(" " + status));
      summary.appendChild(statusLine);
    }

    while (cell.firstChild) {
      cell.removeChild(cell.firstChild);
    }

    cell.appendChild(summary);
    cell.appendChild(anchor);
    cell.title = rawText;
  }

  function convertLegacyInputLinks(doc) {
    Array.prototype.forEach.call(doc.querySelectorAll('a input[type="button"], a input[type="submit"]'), function (input) {
      var link = input.closest("a");
      var label = (input.getAttribute("value") || "").trim();

      if (!link || !label) {
        return;
      }

      var isPrasyarat = /prasyarat/i.test(label);
      var isVerify = /^verify$/i.test(label);
      setLegacyLink(
        doc,
        link,
        isPrasyarat ? "bi-list-check" : (isVerify ? "bi-patch-check" : "bi-box-arrow-up-right"),
        label,
        isPrasyarat ? "action-link" : (isVerify ? "action-link action-link--success" : "legacy-action-link")
      );
    });
  }

  function replaceLegacyStatusImages(doc) {
    var replacements = [
      { pattern: /verification/i, icon: "bi-patch-check-fill", className: "legacy-status-icon legacy-status-icon--info", title: "Verification" },
      { pattern: /checked\.png/i, icon: "bi-check-circle-fill", className: "legacy-status-icon legacy-status-icon--success", title: "Checked" },
      { pattern: /lapor-icon/i, icon: "bi-file-earmark-bar-graph", className: "legacy-status-icon", title: "Laporan", tableOnly: true }
    ];

    Array.prototype.forEach.call(doc.querySelectorAll("img"), function (image) {
      if (image.closest("a")) {
        return;
      }

      var source = image.getAttribute("src") || "";
      var replacement = replacements.find(function (item) {
        return item.pattern.test(source);
      });

      if (!replacement || (replacement.tableOnly && !image.closest("table"))) {
        return;
      }

      var icon = doc.createElement("i");
      icon.className = "bi " + replacement.icon + " " + replacement.className;
      icon.title = image.getAttribute("alt") || replacement.title;
      image.replaceWith(icon);
    });
  }

  function isLegacyDataTable(table) {
    if (!table || table.closest("form") || table.closest(".legacy-table-card")) {
      return false;
    }

    if (table.parentElement && table.parentElement.closest("table")) {
      return false;
    }

    if (table.classList.contains("table-modern") || table.classList.contains("legacy-data-table")) {
      return false;
    }

    var firstRow = table.rows[0];

    if (!firstRow || firstRow.cells.length < 3) {
      return false;
    }

    if (firstRow.querySelector("input, select, textarea, form")) {
      return false;
    }

    return true;
  }

  function enhanceLegacyTables(doc) {
    Array.prototype.forEach.call(doc.querySelectorAll('table[border="1"]'), function (table) {
      if (!isLegacyDataTable(table)) {
        return;
      }

      table.classList.add("table-modern", "legacy-data-table");

      if (table.rows[0]) {
        table.rows[0].classList.add("legacy-table-head");
      }

      var headers = Array.prototype.map.call(table.rows[0] ? table.rows[0].cells : [], function (cell) {
        return cell.textContent.replace(/\s+/g, " ").trim().toLowerCase();
      });

      var wrapper = doc.createElement("div");
      var responsive = doc.createElement("div");
      wrapper.className = "surface-card table-card legacy-table-card";
      responsive.className = "table-responsive";
      table.parentNode.insertBefore(wrapper, table);
      wrapper.appendChild(responsive);
      responsive.appendChild(table);

      Array.prototype.forEach.call(table.rows, function (row, rowIndex) {
        if (rowIndex === 0) {
          return;
        }

        Array.prototype.forEach.call(row.cells, function (cell, cellIndex) {
          var header = headers[cellIndex] || "";

          if (header === "reviewer") {
            cell.classList.add("legacy-reviewer-cell");
            var reviewerText = cell.querySelector("font");

            if (reviewerText) {
              reviewerText.title = reviewerText.textContent.replace(/\s+/g, " ").trim();
            }
          }

          if (/^pra-?syarat$/.test(header)) {
            cell.classList.add("legacy-prasyarat-cell");
            compactPrasyaratCell(doc, cell);
          }

          if (cell.querySelector("a, img, input, select, textarea, table")) {
            return;
          }

          var text = cell.textContent.replace(/\s+/g, " ").trim();

          if (!text || text.length > 32) {
            return;
          }

          var key = statusKeyFor(text);

          if (!key) {
            return;
          }

          var badge = doc.createElement("span");
          badge.className = "status-badge status-" + key;
          badge.textContent = text;
          cell.textContent = "";
          cell.appendChild(badge);
        });
      });
    });
  }

  function hideDuplicateLegacyTitle(doc, pageTitle) {
    var title = (pageTitle || "").trim().toLowerCase();
    var hidden = false;

    if (!title) {
      return;
    }

    Array.prototype.forEach.call(doc.querySelectorAll('font[size="4"], h1, h2'), function (element) {
      if (hidden || element.closest("form, table, .legacy-page-heading")) {
        return;
      }

      var text = element.textContent.replace(/\s+/g, " ").trim().toLowerCase();

      if (text === title || element.tagName === "FONT") {
        element.style.display = "none";
        hidden = true;
      }
    });
  }

  function hideLegacyFormHeading(doc) {
    Array.prototype.forEach.call(doc.querySelectorAll('font[size="4"], font[size="5"], font[size="6"], h1, h2'), function (element, index) {
      if (index > 0 || element.closest("form, table, .legacy-page-heading")) {
        return;
      }

      element.style.display = "none";
    });
  }

  function bindNewWindowForms(doc, win) {
    if (!win || !win.parent || win.parent === win || typeof win.parent.openFormModalForForm !== "function") {
      return;
    }

    Array.prototype.forEach.call(doc.querySelectorAll('form[target="_new"], form[target="_blank"]'), function (form) {
      if (form.getAttribute("data-app-modal-bound") === "true") {
        return;
      }

      form.setAttribute("data-app-modal-bound", "true");
      form.addEventListener("submit", function (event) {
        if (form.getAttribute("data-app-modal-bypass") === "true") {
          return;
        }

        event.preventDefault();
        win.parent.openFormModalForForm(form);
      });
    });
  }

  function enhanceModalForm(doc) {
    var form = null;

    Array.prototype.some.call(doc.querySelectorAll("form"), function (candidate) {
      if (!candidate.querySelector('input[type="submit"], button[type="submit"]')) {
        return false;
      }

      if (candidate.querySelector('input[name="kyw"]')) {
        return false;
      }

      form = candidate;
      return true;
    });

    if (!form) {
      return;
    }

    form.classList.add("legacy-form");

    Array.prototype.forEach.call(form.querySelectorAll('table[border="1"]'), function (table) {
      table.classList.add("legacy-form-table");
    });

    Array.prototype.forEach.call(doc.querySelectorAll("img"), function (image) {
      if (image.closest("form") || image.closest("table")) {
        return;
      }

      image.remove();
    });

    Array.prototype.forEach.call(doc.querySelectorAll('input[type="button"], input[type="submit"], button'), function (button) {
      var label;

      if (button.closest("form")) {
        return;
      }

      label = (button.value || button.textContent || "").replace(/\s+/g, " ").trim().toLowerCase();

      if (/^(back|close|cancel|kembali|tutup)$/.test(label)) {
        button.remove();
      }
    });
  }

  function overrideLegacyWindow(win, isModal) {
    if (!win) {
      return;
    }

    if (typeof win.editWindow === "function") {
      win.editWindow = function (url, title) {
        var target = absoluteUrl(new URL(url, win.location.href).href);
        window.openFormModal(target, title || titleForUrl(target));
      };
    }

    if (!isModal) {
      return;
    }

    win.tutupWindow = function (url) {
      var target = url ? new URL(url, win.location.href).href : null;
      window.closeFormModal(target);
    };

    win.refreshParent = function (url) {
      if (url) {
        window.navigateMainContent(new URL(url, win.location.href).href);
      } else {
        window.reloadMainContent();
      }
    };
  }

  function enhanceMainFrame() {
    var frame = getMainFrame();
    var doc;
    var win;

    if (!frame) {
      return;
    }

    try {
      doc = frame.contentDocument;
      win = frame.contentWindow;

      if (!doc || !doc.body || (doc.contentType && doc.contentType !== "text/html")) {
        return;
      }

      if (doc.querySelector(".module-wrap, .home-wrap, .login-shell")) {
        return;
      }
    } catch (error) {
      return;
    }

    injectTheme(doc);
    doc.body.classList.add("legacy-module");
    var heading = addLegacyHeading(frame, doc);
    var pageTitle = heading ? (heading.getAttribute("data-page-title") || "") : (frame.getAttribute("data-page-title") || "");
    hideDuplicateLegacyTitle(doc, pageTitle);

    if (heading) {
      collectLegacyHeaderActions(doc, heading);
      enhanceLegacyToolbar(doc, pageTitle);
      cleanupLegacyHeader(doc);
    }

    removeLegacyHover(doc);
    enhanceLegacyTables(doc);
    convertLegacyInputLinks(doc);
    decorateLegacyActions(doc);
    decorateActionLinks(doc);
    replaceLegacyStatusImages(doc);
    overrideLegacyWindow(win, false);
    bindNewWindowForms(doc, win);
  }

  function enhanceModalFrame() {
    var doc;
    var win;

    if (!modalFrame) {
      return;
    }

    try {
      doc = modalFrame.contentDocument;
      win = modalFrame.contentWindow;

      if (!doc || !doc.body || !doc.body.children.length) {
        return;
      }

      if (doc.contentType && doc.contentType !== "text/html") {
        return;
      }

      if (doc.querySelector(".module-wrap, .form-card")) {
        return;
      }
    } catch (error) {
      return;
    }

    injectTheme(doc);
    doc.body.classList.add("legacy-module", "legacy-module--form");
    hideLegacyFormHeading(doc);
    enhanceModalForm(doc);
    removeLegacyHover(doc);
    convertLegacyInputLinks(doc);
    decorateLegacyActions(doc);
    decorateActionLinks(doc);
    replaceLegacyStatusImages(doc);
    overrideLegacyWindow(win, true);
  }

  window.reloadMainContent = function () {
    var mainFrame = getMainFrame();

    if (!mainFrame) {
      return;
    }

    try {
      mainFrame.contentWindow.location.reload();
    } catch (error) {
      mainFrame.src = mainFrame.src;
    }
  };

  window.navigateMainContent = function (url) {
    var mainFrame = getMainFrame();

    if (!mainFrame || !url) {
      window.reloadMainContent();
      return;
    }

    try {
      mainFrame.contentWindow.location.href = url;
    } catch (error) {
      mainFrame.src = url;
    }
  };

  window.openFormModal = function (url, title) {
    if (!url) {
      return;
    }

    var target = absoluteUrl(url);
    var instance = getModal();

    if (!instance || !modalFrame) {
      window.location.href = target;
      return;
    }

    if (modalTitle) {
      modalTitle.textContent = title || titleForUrl(target);
    }

    modalFrame.src = target;
    instance.show();
  };

  window.openFormModalForForm = function (form) {
    var instance;
    var title;

    if (!form) {
      return;
    }

    instance = getModal();

    if (!instance || !modalFrame) {
      form.target = "_self";
      form.submit();
      return;
    }

    title = titleForForm(form);

    if (modalTitle) {
      modalTitle.textContent = title;
    }

    form.target = "appFormFrame";
    instance.show();
    form.submit();
  };

  window.closeFormModal = function (url) {
    var instance = getModal();
    var target = url ? absoluteUrl(url) : "";

    if (!instance) {
      if (target) {
        window.location.href = target;
      } else {
        window.location.reload();
      }

      return;
    }

    instance.hide();
    window.setTimeout(function () {
      if (target) {
        window.navigateMainContent(target);
      } else {
        window.reloadMainContent();
      }
    }, 180);
  };

  if (modalElement) {
    modalElement.addEventListener("hidden.bs.modal", function () {
      if (modalFrame) {
        modalFrame.src = "about:blank";
      }
    });
  }

  var mainFrame = getMainFrame();

  if (mainFrame) {
    mainFrame.addEventListener("load", enhanceMainFrame);

    if (mainFrame.contentDocument && mainFrame.contentDocument.readyState === "complete") {
      enhanceMainFrame();
    }
  }

  if (modalFrame) {
    modalFrame.addEventListener("load", enhanceModalFrame);
  }

  window.addEventListener("message", function (event) {
    if (event.origin !== window.location.origin) {
      return;
    }

    if (!event.data || event.data.type !== "app-header-height") {
      return;
    }

    var height = parseInt(event.data.height, 10);

    if (!height || Number.isNaN(height)) {
      return;
    }

    height = Math.max(96, Math.min(220, height));
    document.documentElement.style.setProperty("--app-header-height", height + "px");
  });
})();
