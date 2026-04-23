/**
 * MagicRings — pure WebGL (no Three.js) port of the React Bits component.
 * Renders concentric animated rings over a canvas element.
 *
 * Usage:
 *   new MagicRings(canvasElement, options)
 *   instance.destroy()
 */
(function (global) {
  "use strict";

  var VS = `
    attribute vec2 a_position;
    void main() {
      gl_Position = vec4(a_position, 0.0, 1.0);
    }
  `;

  var FS = `
    precision highp float;

    uniform float uTime, uAttenuation, uLineThickness;
    uniform float uBaseRadius, uRadiusStep, uScaleRate;
    uniform float uOpacity, uNoiseAmount, uRotation, uRingGap;
    uniform float uFadeIn, uFadeOut;
    uniform float uMouseInfluence, uHoverAmount, uHoverScale, uParallax, uBurst;
    uniform vec2  uResolution, uMouse;
    uniform vec3  uColor, uColorTwo;
    uniform int   uRingCount;

    const float HP    = 1.5707963;
    const float CYCLE = 3.45;

    float fade(float t) {
      return t < uFadeIn
        ? smoothstep(0.0, uFadeIn, t)
        : 1.0 - smoothstep(uFadeOut, CYCLE - 0.2, t);
    }

    float ring(vec2 p, float ri, float cut, float t0, float px) {
      float t = mod(uTime + t0, CYCLE);
      float r = ri + t / CYCLE * uScaleRate;
      float d = abs(length(p) - r);
      float a = atan(abs(p.y), abs(p.x)) / HP;
      float th = max(1.0 - a, 0.5) * px * uLineThickness;
      float h  = (1.0 - smoothstep(th, th * 1.5, d)) + 1.0;
      d += pow(cut * a, 3.0) * r;
      return h * exp(-uAttenuation * d) * fade(t);
    }

    void main() {
      float px = 1.0 / min(uResolution.x, uResolution.y);
      vec2  p  = (gl_FragCoord.xy - 0.5 * uResolution.xy) * px;

      float cr = cos(uRotation), sr = sin(uRotation);
      p = mat2(cr, -sr, sr, cr) * p;
      p -= uMouse * uMouseInfluence;

      float sc = mix(1.0, uHoverScale, uHoverAmount) + uBurst * 0.3;
      p /= sc;

      vec3  c   = vec3(0.0);
      float rcf = max(float(uRingCount) - 1.0, 1.0);

      for (int i = 0; i < 10; i++) {
        if (i >= uRingCount) break;
        float fi  = float(i);
        vec2  pr  = p - fi * uParallax * uMouse;
        vec3  rc  = mix(uColor, uColorTwo, fi / rcf);
        c = mix(c, rc, vec3(ring(pr,
              uBaseRadius + fi * uRadiusStep,
              pow(uRingGap, fi),
              i == 0 ? 0.0 : 2.95 * fi,
              px)));
      }

      c *= 1.0 + uBurst * 2.0;
      float n = fract(sin(dot(gl_FragCoord.xy + uTime * 100.0,
                              vec2(12.9898, 78.233))) * 43758.5453);
      c += (n - 0.5) * uNoiseAmount;

      gl_FragColor = vec4(c, max(c.r, max(c.g, c.b)) * uOpacity);
    }
  `;

  function hexToRgb(hex) {
    hex = hex.replace("#", "");
    if (hex.length === 3)
      hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
    var r = parseInt(hex.slice(0, 2), 16) / 255;
    var g = parseInt(hex.slice(2, 4), 16) / 255;
    var b = parseInt(hex.slice(4, 6), 16) / 255;
    return [r, g, b];
  }

  function compileShader(gl, type, src) {
    var s = gl.createShader(type);
    gl.shaderSource(s, src);
    gl.compileShader(s);
    if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) {
      console.warn("MagicRings shader error:", gl.getShaderInfoLog(s));
      gl.deleteShader(s);
      return null;
    }
    return s;
  }

  function MagicRings(canvas, opts) {
    var o = Object.assign(
      {
        color: "#2d5da1",
        colorTwo: "#ff4d4d",
        ringCount: 6,
        speed: 0.8,
        attenuation: 10,
        lineThickness: 2,
        baseRadius: 0.32,
        radiusStep: 0.1,
        scaleRate: 0.1,
        opacity: 0.92,
        blur: 0,
        noiseAmount: 0.06,
        rotation: 0,
        ringGap: 1.5,
        fadeIn: 0.7,
        fadeOut: 0.5,
        followMouse: true,
        mouseInfluence: 0.15,
        hoverScale: 1.15,
        parallax: 0.04,
        clickBurst: true,
      },
      opts || {},
    );

    var gl =
      canvas.getContext("webgl") || canvas.getContext("experimental-webgl");
    if (!gl) return;

    var vs = compileShader(gl, gl.VERTEX_SHADER, VS);
    var fs = compileShader(gl, gl.FRAGMENT_SHADER, FS);
    if (!vs || !fs) return;

    var prog = gl.createProgram();
    gl.attachShader(prog, vs);
    gl.attachShader(prog, fs);
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) {
      console.warn("MagicRings link error:", gl.getProgramInfoLog(prog));
      return;
    }
    gl.useProgram(prog);

    // Full-screen quad
    var buf = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(
      gl.ARRAY_BUFFER,
      new Float32Array([-1, -1, 1, -1, -1, 1, 1, -1, 1, 1, -1, 1]),
      gl.STATIC_DRAW,
    );
    var aPos = gl.getAttribLocation(prog, "a_position");
    gl.enableVertexAttribArray(aPos);
    gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 0, 0);

    // Uniform locations
    function ul(name) {
      return gl.getUniformLocation(prog, name);
    }
    var U = {
      time: ul("uTime"),
      aten: ul("uAttenuation"),
      thick: ul("uLineThickness"),
      base: ul("uBaseRadius"),
      step: ul("uRadiusStep"),
      scale: ul("uScaleRate"),
      opacity: ul("uOpacity"),
      noise: ul("uNoiseAmount"),
      rot: ul("uRotation"),
      gap: ul("uRingGap"),
      fadeIn: ul("uFadeIn"),
      fadeOut: ul("uFadeOut"),
      res: ul("uResolution"),
      mouse: ul("uMouse"),
      mInfluence: ul("uMouseInfluence"),
      hover: ul("uHoverAmount"),
      hScale: ul("uHoverScale"),
      par: ul("uParallax"),
      burst: ul("uBurst"),
      rings: ul("uRingCount"),
      color: ul("uColor"),
      color2: ul("uColorTwo"),
    };

    var mouse = [0, 0];
    var smoothMouse = [0, 0];
    var hoverAmt = 0;
    var isHovered = false;
    var burstVal = 0;
    var raf;

    function resize() {
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      var w = canvas.clientWidth;
      var h = canvas.clientHeight;
      canvas.width = w * dpr;
      canvas.height = h * dpr;
      gl.viewport(0, 0, canvas.width, canvas.height);
    }
    resize();

    var ro = new (
      window.ResizeObserver ||
      function (cb) {
        window.addEventListener("resize", function () {
          cb();
        });
        this.observe = function () {};
        this.disconnect = function () {};
      }
    )(resize);
    ro.observe(canvas);

    function onMove(e) {
      var r = canvas.getBoundingClientRect();
      mouse[0] = (e.clientX - r.left) / r.width - 0.5;
      mouse[1] = -((e.clientY - r.top) / r.height - 0.5);
    }
    function onEnter() {
      isHovered = true;
    }
    function onLeave() {
      isHovered = false;
      mouse[0] = mouse[1] = 0;
    }
    function onClick() {
      burstVal = 1;
    }

    canvas.addEventListener("mousemove", onMove);
    canvas.addEventListener("mouseenter", onEnter);
    canvas.addEventListener("mouseleave", onLeave);
    canvas.addEventListener("click", onClick);

    function lerp(a, b, t) {
      return a + (b - a) * t;
    }

    function draw(ts) {
      raf = requestAnimationFrame(draw);
      smoothMouse[0] = lerp(smoothMouse[0], mouse[0], 0.08);
      smoothMouse[1] = lerp(smoothMouse[1], mouse[1], 0.08);
      hoverAmt = lerp(hoverAmt, isHovered ? 1 : 0, 0.08);
      burstVal *= 0.95;
      if (burstVal < 0.001) burstVal = 0;

      gl.clear(gl.COLOR_BUFFER_BIT);

      var t = ts * 0.001 * o.speed;
      var c1 = hexToRgb(o.color);
      var c2 = hexToRgb(o.colorTwo);

      gl.uniform1f(U.time, t);
      gl.uniform1f(U.aten, o.attenuation);
      gl.uniform1f(U.thick, o.lineThickness);
      gl.uniform1f(U.base, o.baseRadius);
      gl.uniform1f(U.step, o.radiusStep);
      gl.uniform1f(U.scale, o.scaleRate);
      gl.uniform1f(U.opacity, o.opacity);
      gl.uniform1f(U.noise, o.noiseAmount);
      gl.uniform1f(U.rot, (o.rotation * Math.PI) / 180);
      gl.uniform1f(U.gap, o.ringGap);
      gl.uniform1f(U.fadeIn, o.fadeIn);
      gl.uniform1f(U.fadeOut, o.fadeOut);
      gl.uniform2f(U.res, canvas.width, canvas.height);
      gl.uniform2f(U.mouse, smoothMouse[0], smoothMouse[1]);
      gl.uniform1f(U.mInfluence, o.followMouse ? o.mouseInfluence : 0);
      gl.uniform1f(U.hover, hoverAmt);
      gl.uniform1f(U.hScale, o.hoverScale);
      gl.uniform1f(U.par, o.parallax);
      gl.uniform1f(U.burst, o.clickBurst ? burstVal : 0);
      gl.uniform1i(U.rings, o.ringCount);
      gl.uniform3fv(U.color, c1);
      gl.uniform3fv(U.color2, c2);

      gl.drawArrays(gl.TRIANGLES, 0, 6);
    }

    gl.enable(gl.BLEND);
    gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
    gl.clearColor(0, 0, 0, 0);
    raf = requestAnimationFrame(draw);

    this.destroy = function () {
      cancelAnimationFrame(raf);
      ro.disconnect();
      canvas.removeEventListener("mousemove", onMove);
      canvas.removeEventListener("mouseenter", onEnter);
      canvas.removeEventListener("mouseleave", onLeave);
      canvas.removeEventListener("click", onClick);
    };
  }

  global.MagicRings = MagicRings;
})(window);
