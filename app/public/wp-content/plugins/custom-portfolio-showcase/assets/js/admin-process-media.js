(function () {
	'use strict';

	var search = document.getElementById('cps-portfolio-search');
	var select = document.getElementById('cps-linked-portfolio');
	var preview = document.getElementById('cps-portfolio-preview');
	var type = document.getElementById('cps-video-type');
	var urlRow = document.getElementById('cps-video-url-row');
	var fileRow = document.getElementById('cps-video-file-row');
	var audioUrl = document.getElementById('cps-audio-url');
	var audioId = document.getElementById('cps-audio-id');
	var player = document.getElementById('cps-audio-player');
	var status = document.getElementById('cps-audio-status');
	var recorder;
	var chunks = [];

	function showPortfolio() {
		if (!select || !preview) {
			return;
		}
		var option = select.options[select.selectedIndex];
		var thumb = option ? option.getAttribute('data-thumb') : '';
		preview.textContent = '';
		if (!thumb) {
			return;
		}
		var image = document.createElement('img');
		image.src = thumb;
		image.alt = option.textContent || '';
		image.width = 80;
		preview.appendChild(image);
	}

	function showVideoFields() {
		if (!type) {
			return;
		}
		var hosted = type.value === 'self_hosted';
		urlRow.hidden = hosted || type.value === 'none';
		fileRow.hidden = !hosted;
	}

	if (search && select) {
		search.addEventListener('input', function () {
			var query = search.value.toLowerCase();
			Array.prototype.forEach.call(select.options, function (option) {
				option.hidden = query && option.textContent.toLowerCase().indexOf(query) === -1 && option.value !== '0';
			});
		});
	}
	if (select) {
		select.addEventListener('change', showPortfolio);
		showPortfolio();
	}
	if (type) {
		type.addEventListener('change', showVideoFields);
		showVideoFields();
	}

	function setAudio(id, url) {
		audioId.value = id || '';
		audioUrl.value = url || '';
		if (url) {
			player.src = url;
			player.hidden = false;
		} else {
			player.removeAttribute('src');
			player.hidden = true;
		}
	}

	document.getElementById('cps-audio-pick').addEventListener('click', function () {
		var frame = wp.media({
			title: 'Audio',
			library: { type: 'audio' },
			multiple: false
		});
		frame.on('select', function () {
			var file = frame.state().get('selection').first().toJSON();
			setAudio(file.id, file.url);
		});
		frame.open();
	});

	document.getElementById('cps-audio-remove').addEventListener('click', function () {
		setAudio('', '');
		status.textContent = '';
	});

	document.getElementById('cps-audio-record').addEventListener('click', function () {
		if (!window.isSecureContext) {
			status.textContent = 'อัดเสียงได้เมื่อเปิดเว็บด้วย https เท่านั้น เปิด https://' + window.location.hostname + '/wp-admin/ แล้วลองใหม่';
			return;
		}
		if (!navigator.mediaDevices || !window.MediaRecorder) {
			status.textContent = 'เบราว์เซอร์นี้ไม่รองรับการอัดเสียง';
			return;
		}
		navigator.mediaDevices.getUserMedia({ audio: true }).then(function (stream) {
			chunks = [];
			recorder = new MediaRecorder(stream);
			recorder.ondataavailable = function (event) {
				if (event.data.size) {
					chunks.push(event.data);
				}
			};
			recorder.onstop = function () {
				stream.getTracks().forEach(function (track) { track.stop(); });
				var blob = new Blob(chunks, { type: 'audio/webm' });
				var body = new FormData();
				body.append('action', 'cps_save_process_audio');
				body.append('nonce', cpsProcessMedia.nonce);
				body.append('post_id', String(cpsProcessMedia.postId));
				body.append('audio', blob, 'recording.webm');
				status.textContent = 'Saving…';
				window.fetch(cpsProcessMedia.ajax, { method: 'POST', body: body, credentials: 'same-origin' })
					.then(function (response) { return response.json(); })
					.then(function (payload) {
						if (!payload.success) {
							status.textContent = (payload.data && payload.data.message) || 'Could not save the recording.';
							return;
						}
						setAudio(payload.data.id, payload.data.url);
						status.textContent = 'Recording saved.';
					})
					.catch(function () {
						status.textContent = 'Could not save the recording.';
					});
			};
			recorder.start();
			document.getElementById('cps-audio-record').style.display = 'none';
			document.getElementById('cps-audio-stop').style.display = '';
			status.textContent = 'กำลังอัด…';
		}).catch(function () {
			status.textContent = 'Microphone access was blocked.';
		});
	});

	document.getElementById('cps-audio-stop').addEventListener('click', function () {
		if (recorder && recorder.state === 'recording') {
			recorder.stop();
		}
		document.getElementById('cps-audio-record').style.display = '';
		document.getElementById('cps-audio-stop').style.display = 'none';
	});

	document.getElementById('cps-video-pick').addEventListener('click', function () {
		var frame = wp.media({
			title: 'MP4',
			library: { type: 'video' },
			multiple: false
		});
		frame.on('select', function () {
			var file = frame.state().get('selection').first().toJSON();
			document.getElementById('cps-video-file').value = file.id;
			var box = document.getElementById('cps-video-preview');
			box.textContent = '';
			var video = document.createElement('video');
			video.controls = true;
			video.src = file.url;
			box.appendChild(video);
		});
		frame.open();
	});
})();
