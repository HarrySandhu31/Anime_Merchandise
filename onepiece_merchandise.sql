-- Create the database
CREATE DATABASE IF NOT EXISTS anime_merchandise;
USE anime_merchandise;

-- Create the table for One Piece merchandise
CREATE TABLE IF NOT EXISTS onepiece_merch (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    amazon_search_url VARCHAR(500),
    image_path VARCHAR(500)
);

-- Insert the data from onepieceM.html
INSERT INTO onepiece_merch (name, description, amazon_search_url, image_path) VALUES
('Monkey D. Luffy Figure', 'High-quality Monkey D. Luffy Figure for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Monkey+D.+Luffy+Figure', '/home/nav/Downloads/one1.jpg'),
('Roronoa Zoro Sword Replica', 'High-quality Roronoa Zoro Sword Replica for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Roronoa+Zoro+Sword+Replica', '/home/nav/Downloads/one2.jpg'),
('Straw Hat', 'High-quality Straw Hat for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Straw+Hat', '/home/nav/Downloads/one3.jpg'),
('Wanted Poster Set', 'High-quality Wanted Poster Set for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Wanted+Poster+Set', '/home/nav/Downloads/one4.jpg'),
('Tony Tony Chopper Plush', 'High-quality Tony Tony Chopper Plush for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Tony+Tony+Chopper+Plush', '/home/nav/Downloads/one5.jpg'),
('Thousand Sunny Ship Model', 'High-quality Thousand Sunny Ship Model for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Thousand+Sunny+Ship+Model', '/home/nav/Downloads/one6.jpg'),
('Sanji Action Figure', 'High-quality Sanji Action Figure for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Sanji+Action+Figure', '/home/nav/Downloads/one7.jpg'),
('Nami Clima-Tact Replica', 'High-quality Nami Clima-Tact Replica for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Nami+Clima-Tact+Replica', '/home/nav/Downloads/one8.jpg'),
('Devil Fruit Night Light', 'High-quality Devil Fruit Night Light for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Devil+Fruit+Night+Light', '/home/nav/Downloads/one9.jpg'),
('One Piece Manga Box Set', 'High-quality One Piece Manga Box Set for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=One+Piece+Manga+Box+Set', '/home/nav/Downloads/one10.jpg'),
('Going Merry Ship Model', 'High-quality Going Merry Ship Model for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Going+Merry+Ship+Model', '/home/nav/Downloads/one11.jpg'),
('Usopp Slingshot Prop', 'High-quality Usopp Slingshot Prop for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Usopp+Slingshot+Prop', '/home/nav/Downloads/one12.jpg'),
('Nico Robin Figure', 'High-quality Nico Robin Figure for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Nico+Robin+Figure', '/home/nav/Downloads/one13.jpg'),
('Franky Shogun Figure', 'High-quality Franky Shogun Figure for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Franky+Shogun+Figure', '/home/nav/Downloads/one14.jpg'),
('Brook Soul King Guitar Prop', 'High-quality Brook Soul King Guitar Prop for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Brook+Soul+King+Guitar+Prop', '/home/nav/Downloads/one15.jpg'),
('Trafalgar Law Sword', 'High-quality Trafalgar Law Sword for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Trafalgar+Law+Sword', '/home/nav/Downloads/one16.jpg'),
('Portgas D. Ace Figure', 'High-quality Portgas D. Ace Figure for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Portgas+D.+Ace+Figure', '/home/nav/Downloads/one17.jpg'),
('Sabo Pipe Weapon Replica', 'High-quality Sabo Pipe Weapon Replica for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Sabo+Pipe+Weapon+Replica', '/home/nav/Downloads/one18.jpg'),
('Donquixote Doflamingo Glasses', 'High-quality Donquixote Doflamingo Glasses for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Donquixote+Doflamingo+Glasses', '/home/nav/Downloads/one19.jpg'),
('Boa Hancock Figure', 'High-quality Boa Hancock Figure for any fan! A perfect addition to your collection. Includes intricate detailing and durable materials.', 'https://www.amazon.in/s?k=Boa+Hancock+Figure', '/home/nav/Downloads/one20.jpg');
