const ddevUrl = process.env.DDEV_PRIMARY_URL_WITHOUT_PORT;
const devServerUrl = ddevUrl ? new URL(ddevUrl) : null;

if (devServerUrl) {
  devServerUrl.port = "5177";
}

export default {
  vite: {
    server: {
      ...(devServerUrl && {
        host: "0.0.0.0",
        allowedHosts: [devServerUrl.hostname],
        origin: devServerUrl.origin,
      }),
      cors: {
        origin: "*",
      },
    },
  },
};
