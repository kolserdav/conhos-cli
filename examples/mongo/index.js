// @ts-check
import { MongoClient } from 'mongodb';
import http from 'http';

const MONGO_URL_DEFAULT = 'mongo';
const DB_NAME_DEFAULT = 'mongo_db';

const dbName = process.env.MONGO_DATABASE || DB_NAME_DEFAULT;

// Create a local server to receive data from
const server = http.createServer(async (req, res) => {
  res.writeHead(200, { 'Content-Type': 'application/json' });
  console.info('Request', req.headers);
  const url = process.env.MONGO_CONNECT_URL || MONGO_URL_DEFAULT;
  if (url === MONGO_URL_DEFAULT) {
    console.warn(
      '[warn] environment variable MONGO_CONNECT_URL is not set, using default:',
      MONGO_URL_DEFAULT
    );
  }
  res.end(
    JSON.stringify({
      data: await getDocs(url),
    })
  );
});

const port = process.env.PORT || 3000;
server.listen(port, () => {
  console.log('Server is listenning at port ', port);
});

/**
 * @param {string} url
 * @returns
 */
async function getDocs(url) {
  console.info('Connecting to mongo', url);
  const client = new MongoClient(url);
  let error = '';
  await client.connect().catch((e) => {
    const mess = 'Failed to connect mongo';
    console.error(mess, e);
    error = `${mess}: ${e.message}`;
  });
  if (error) {
    return error;
  }
  console.log('Connected successfully to server');
  const db = client.db(dbName);
  const collection = db.collection('documents');

  await collection.insertOne({ hello: 'World!' }).catch((e) => {
    const mess = 'Failed to insert';
    console.error(mess, e);
    error = `${mess}: ${e.message}`;
  });
  if (error) {
    return error;
  }
  const res = await collection.find().toArray();
  await client.close();
  return res;
}
