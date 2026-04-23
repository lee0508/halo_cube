import * as THREE from "three";
/* assets/js/app.js - simplified scene based on three.js creating-a-scene */
const container = document.getElementById("three-container");

const scene = new THREE.Scene();

const camera = new THREE.PerspectiveCamera(
  35,
  container.clientWidth / container.clientHeight,
  0.1,
  100
);
camera.position.set(0, 0.3, 8);

const renderer = new THREE.WebGLRenderer({
  antialias: true,
  alpha: true
});
renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
renderer.setSize(container.clientWidth, container.clientHeight);
renderer.outputColorSpace = THREE.SRGBColorSpace;
container.appendChild(renderer.domElement);

// PNG image as layered 3D card (no depth map required)
const textureLoader = new THREE.TextureLoader();
const productTexture = textureLoader.load("assets/images/product03.png");
productTexture.colorSpace = THREE.SRGBColorSpace;

const root = new THREE.Group();
scene.add(root);

const productGeometry = new THREE.PlaneGeometry(1, 1);
const productMaterial = new THREE.MeshStandardMaterial({
  map: productTexture,
  transparent: true,
  alphaTest: 0.05,
  side: THREE.DoubleSide
});
const productMesh = new THREE.Mesh(productGeometry, productMaterial);
root.add(productMesh);

const backMaterial = new THREE.MeshStandardMaterial({
  map: productTexture,
  transparent: true,
  alphaTest: 0.05,
  side: THREE.DoubleSide,
  opacity: 0.26,
  color: 0x86cbff
});
const backMesh = new THREE.Mesh(productGeometry, backMaterial);
backMesh.position.z = -0.09;
root.add(backMesh);

const glowGeometry = new THREE.PlaneGeometry(8, 8);
const glowMaterial = new THREE.ShaderMaterial({
  transparent: true,
  depthWrite: false,
  uniforms: {
    colorA: { value: new THREE.Color(0x34b8ff) },
    colorB: { value: new THREE.Color(0x12253d) }
  },
  vertexShader: `
    varying vec2 vUv;
    void main() {
      vUv = uv;
      gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
  `,
  fragmentShader: `
    varying vec2 vUv;
    uniform vec3 colorA;
    uniform vec3 colorB;
    void main() {
      vec2 uv = vUv - 0.5;
      float dist = length(uv);
      float alpha = smoothstep(0.62, 0.0, dist) * 0.42;
      vec3 color = mix(colorA, colorB, dist * 1.7);
      gl_FragColor = vec4(color, alpha);
    }
  `
});
const glowMesh = new THREE.Mesh(glowGeometry, glowMaterial);
glowMesh.position.z = -2.2;
root.add(glowMesh);

const frame = new THREE.LineSegments(
  new THREE.EdgesGeometry(new THREE.BoxGeometry(3.45, 3.45, 3.45)),
  new THREE.LineBasicMaterial({ color: 0x79d6ff, transparent: true, opacity: 0.52 })
);
frame.position.z = -0.15;
root.add(frame);

const keyLight = new THREE.DirectionalLight(0xc5ecff, 1.5);
keyLight.position.set(2.8, 3.4, 4.8);
scene.add(keyLight);

const rimLight = new THREE.DirectionalLight(0x4aa8ff, 1.25);
rimLight.position.set(-4.2, 2.1, -2.8);
scene.add(rimLight);

function fitPlaneToView() {
  if (!productTexture.image) return;
  const imageAspect = productTexture.image.width / productTexture.image.height;
  const distance = camera.position.z - productMesh.position.z;
  const fov = THREE.MathUtils.degToRad(camera.fov);
  const viewHeight = 2 * Math.tan(fov / 2) * distance;
  const viewWidth = viewHeight * camera.aspect;
  const padding = 0.8;
  let w = 1;
  let h = 1;
  if (imageAspect > viewWidth / viewHeight) {
    w = viewWidth * padding;
    h = w / imageAspect;
  } else {
    h = viewHeight * padding;
    w = h * imageAspect;
  }
  productMesh.scale.set(w, h, 1);
  backMesh.scale.set(w, h, 1);
}

if (productTexture.image) fitPlaneToView();
else productTexture.addEventListener("update", fitPlaneToView);

let mouseX = 0;
let mouseY = 0;
window.addEventListener("mousemove", (e) => {
  mouseX = (e.clientX / window.innerWidth) * 2 - 1;
  mouseY = -(e.clientY / window.innerHeight) * 2 + 1;
});

function animate() {
  requestAnimationFrame(animate);
  const t = performance.now() * 0.001;
  root.rotation.y += 0.0035;
  root.rotation.y += (mouseX * 0.22 - root.rotation.y) * 0.04;
  root.rotation.x += ((mouseY * 0.12) - root.rotation.x) * 0.04;
  camera.position.x += (mouseX * 0.45 - camera.position.x) * 0.03;
  camera.position.y += (0.3 + mouseY * 0.18 - camera.position.y) * 0.03;
  frame.material.opacity = 0.45 + Math.sin(t * 1.8) * 0.08;
  camera.lookAt(0, 0.02, 0);
  renderer.render(scene, camera);
}

animate();

window.addEventListener("resize", () => {
  camera.aspect = container.clientWidth / container.clientHeight;
  camera.updateProjectionMatrix();
  renderer.setSize(container.clientWidth, container.clientHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  fitPlaneToView();
});
