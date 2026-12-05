export function createLiquidTransition(frame) {
    const canvas = document.createElement('canvas');
    canvas.className = 'slideshow-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    canvas.hidden = true;
    const gl = canvas.getContext('webgl', { alpha: false, antialias: false, depth: false, powerPreference: 'low-power' });
    if (!gl) return null;

    const sources = [
        `attribute vec2 position;
        varying vec2 uv;
        void main() {
            uv = position * 0.5 + 0.5;
            gl_Position = vec4(position, 0.0, 1.0);
        }`,
        `precision mediump float;
        varying vec2 uv;
        uniform sampler2D previous;
        uniform sampler2D next;
        uniform vec2 ratios;
        uniform float aspect;
        uniform float progress;
        uniform float direction;
        vec2 cover(vec2 point, float ratio) {
            vec2 scale = vec2(min(aspect / ratio, 1.0), min(ratio / aspect, 1.0));
            return vec2((point.x - 0.5) * scale.x + 0.5, 1.0 - (1.0 - point.y) * scale.y);
        }
        void main() {
            float strength = sin(progress * 3.14159265);
            float edge = mix(-0.35, 1.35, progress);
            float x = direction > 0.0 ? uv.x : 1.0 - uv.x;
            float wave = sin(uv.y * 7.0 + progress * 4.0) * 0.07 * strength;
            float blend = 1.0 - smoothstep(edge - 0.16, edge + 0.16, x + wave);
            float lens = exp(-pow((x - edge) * 3.0, 2.0)) * strength * 0.12;
            vec2 offset = vec2(direction * lens, sin(uv.y * 8.0 + progress * 5.0) * lens * 0.25);
            vec2 point = (uv - 0.5) / (1.0 + strength * 0.035) + 0.5;
            vec4 before = texture2D(previous, cover(point + offset * progress, ratios.x));
            vec4 after = texture2D(next, cover(point - offset * (1.0 - progress), ratios.y));
            gl_FragColor = mix(before, after, blend);
        }`,
    ];
    const program = gl.createProgram();
    const shaders = sources.map((source, index) => {
        const shader = gl.createShader(index === 0 ? gl.VERTEX_SHADER : gl.FRAGMENT_SHADER);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        gl.attachShader(program, shader);
        return shader;
    });
    gl.linkProgram(program);
    const compiled = shaders.every(shader => gl.getShaderParameter(shader, gl.COMPILE_STATUS)) && gl.getProgramParameter(program, gl.LINK_STATUS);
    shaders.forEach(shader => gl.deleteShader(shader));
    if (!compiled) {
        gl.deleteProgram(program);
        return null;
    }
    gl.useProgram(program);
    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
    const position = gl.getAttribLocation(program, 'position');
    gl.enableVertexAttribArray(position);
    gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);
    gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);
    const uniforms = Object.fromEntries(['previous', 'next', 'ratios', 'aspect', 'progress', 'direction'].map(name => [name, gl.getUniformLocation(program, name)]));
    const textures = [gl.createTexture(), gl.createTexture()];
    let cancel = () => {};
    let available = true;
    frame.append(canvas);
    canvas.addEventListener('webglcontextlost', () => { available = false; cancel(); });
    window.addEventListener('resize', () => cancel());

    return (previous, next, direction) => {
        if (!available || gl.isContextLost()) return null;
        const density = Math.min(window.devicePixelRatio || 1, 1.5);
        canvas.width = Math.round(frame.clientWidth * density);
        canvas.height = Math.round(frame.clientHeight * density);
        gl.viewport(0, 0, canvas.width, canvas.height);
        try {
            [previous, next].forEach((photo, index) => {
                gl.activeTexture(gl.TEXTURE0 + index);
                gl.bindTexture(gl.TEXTURE_2D, textures[index]);
                gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
                gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
                gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
                gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
                gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, photo);
            });
            if (gl.getError() !== gl.NO_ERROR) return null;
        } catch {
            return null;
        }
        gl.uniform1i(uniforms.previous, 0);
        gl.uniform1i(uniforms.next, 1);
        gl.uniform2f(uniforms.ratios, previous.naturalWidth / previous.naturalHeight, next.naturalWidth / next.naturalHeight);
        gl.uniform1f(uniforms.aspect, canvas.width / canvas.height);
        gl.uniform1f(uniforms.direction, direction);
        let tick;
        const finished = new Promise(resolve => {
            cancel = () => { cancelAnimationFrame(tick); canvas.hidden = true; resolve(); };
            const start = performance.now();
            const draw = time => {
                const progress = Math.min((time - start) / 1150, 1);
                gl.uniform1f(uniforms.progress, (1 - Math.cos(progress * Math.PI)) / 2);
                gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
                canvas.hidden = false;
                if (progress < 1) tick = requestAnimationFrame(draw);
                else resolve();
            };
            draw(start);
        });
        return { finished, cancel: () => cancel() };
    };
}
