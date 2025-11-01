--
-- PostgreSQL database dump
--

\restrict KqiDbcdQhqfpfPPHyaoGZiBIsBkiXIg0l1ZD7Ars3pXrK7B7ebdIDuSaoqdj7Jm

-- Dumped from database version 15.14 (Debian 15.14-1.pgdg13+1)
-- Dumped by pg_dump version 15.14 (Debian 15.14-1.pgdg13+1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: cart_items; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.cart_items (
    cart_item_id integer NOT NULL,
    buyer_id integer NOT NULL,
    product_id integer NOT NULL,
    quantity integer DEFAULT 1 NOT NULL,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now()
);


ALTER TABLE public.cart_items OWNER TO nimons_user;

--
-- Name: cart_items_cart_item_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.cart_items_cart_item_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.cart_items_cart_item_id_seq OWNER TO nimons_user;

--
-- Name: cart_items_cart_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.cart_items_cart_item_id_seq OWNED BY public.cart_items.cart_item_id;


--
-- Name: categories; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.categories (
    category_id integer NOT NULL,
    name character varying(100) NOT NULL
);


ALTER TABLE public.categories OWNER TO nimons_user;

--
-- Name: categories_category_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.categories_category_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.categories_category_id_seq OWNER TO nimons_user;

--
-- Name: categories_category_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.categories_category_id_seq OWNED BY public.categories.category_id;


--
-- Name: category_item; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.category_item (
    category_id integer NOT NULL,
    product_id integer NOT NULL
);


ALTER TABLE public.category_item OWNER TO nimons_user;

--
-- Name: order_items; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.order_items (
    order_item_id integer NOT NULL,
    order_id integer NOT NULL,
    product_id integer,
    quantity integer NOT NULL,
    price_at_order bigint NOT NULL,
    subtotal bigint NOT NULL
);


ALTER TABLE public.order_items OWNER TO nimons_user;

--
-- Name: order_items_order_item_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.order_items_order_item_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.order_items_order_item_id_seq OWNER TO nimons_user;

--
-- Name: order_items_order_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.order_items_order_item_id_seq OWNED BY public.order_items.order_item_id;


--
-- Name: orders; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.orders (
    order_id integer NOT NULL,
    buyer_id integer,
    store_id integer,
    total_price bigint NOT NULL,
    shipping_address text NOT NULL,
    status text DEFAULT 'waiting_approval'::text NOT NULL,
    reject_reason text,
    confirmed_at timestamp without time zone,
    delivery_time timestamp without time zone,
    received_at timestamp without time zone,
    created_at timestamp without time zone DEFAULT now(),
    CONSTRAINT orders_status_check CHECK ((status = ANY (ARRAY['waiting_approval'::text, 'approved'::text, 'rejected'::text, 'on_delivery'::text, 'received'::text])))
);


ALTER TABLE public.orders OWNER TO nimons_user;

--
-- Name: orders_order_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.orders_order_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.orders_order_id_seq OWNER TO nimons_user;

--
-- Name: orders_order_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.orders_order_id_seq OWNED BY public.orders.order_id;


--
-- Name: products; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.products (
    product_id integer NOT NULL,
    store_id integer NOT NULL,
    product_name character varying(200) NOT NULL,
    description text,
    price bigint NOT NULL,
    stock integer DEFAULT 0,
    main_image_path text,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now(),
    deleted_at timestamp without time zone
);


ALTER TABLE public.products OWNER TO nimons_user;

--
-- Name: products_product_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.products_product_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.products_product_id_seq OWNER TO nimons_user;

--
-- Name: products_product_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.products_product_id_seq OWNED BY public.products.product_id;


--
-- Name: stores; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.stores (
    store_id integer NOT NULL,
    user_id integer NOT NULL,
    store_name character varying(150) NOT NULL,
    store_description text,
    store_logo_path text,
    balance bigint DEFAULT 0,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now()
);


ALTER TABLE public.stores OWNER TO nimons_user;

--
-- Name: stores_store_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.stores_store_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.stores_store_id_seq OWNER TO nimons_user;

--
-- Name: stores_store_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.stores_store_id_seq OWNED BY public.stores.store_id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: nimons_user
--

CREATE TABLE public.users (
    user_id integer NOT NULL,
    email character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    role text NOT NULL,
    name character varying(255) NOT NULL,
    address text,
    balance bigint DEFAULT 0,
    created_at timestamp without time zone DEFAULT now(),
    updated_at timestamp without time zone DEFAULT now(),
    CONSTRAINT users_role_check CHECK ((role = ANY (ARRAY['BUYER'::text, 'SELLER'::text])))
);


ALTER TABLE public.users OWNER TO nimons_user;

--
-- Name: users_user_id_seq; Type: SEQUENCE; Schema: public; Owner: nimons_user
--

CREATE SEQUENCE public.users_user_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_user_id_seq OWNER TO nimons_user;

--
-- Name: users_user_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: nimons_user
--

ALTER SEQUENCE public.users_user_id_seq OWNED BY public.users.user_id;


--
-- Name: cart_items cart_item_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items ALTER COLUMN cart_item_id SET DEFAULT nextval('public.cart_items_cart_item_id_seq'::regclass);


--
-- Name: categories category_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.categories ALTER COLUMN category_id SET DEFAULT nextval('public.categories_category_id_seq'::regclass);


--
-- Name: order_items order_item_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items ALTER COLUMN order_item_id SET DEFAULT nextval('public.order_items_order_item_id_seq'::regclass);


--
-- Name: orders order_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders ALTER COLUMN order_id SET DEFAULT nextval('public.orders_order_id_seq'::regclass);


--
-- Name: products product_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.products ALTER COLUMN product_id SET DEFAULT nextval('public.products_product_id_seq'::regclass);


--
-- Name: stores store_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores ALTER COLUMN store_id SET DEFAULT nextval('public.stores_store_id_seq'::regclass);


--
-- Name: users user_id; Type: DEFAULT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.users ALTER COLUMN user_id SET DEFAULT nextval('public.users_user_id_seq'::regclass);


--
-- Data for Name: cart_items; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.cart_items (cart_item_id, buyer_id, product_id, quantity, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.categories (category_id, name) FROM stdin;
1	Amazon Fashion
2	Appliances
3	Baby Fashion
4	Backpacks
5	Car Electronics
6	Casual Shoes
7	Clothing
8	Conditioners
9	Cycling
10	Diet and Nutrition
11	Dog Supplies
12	Electronics
13	Home and Kitchen
14	Make-up
15	Pet Supplies
16	Shirts
17	Shoes
18	Sportswear
19	Televisions
20	Toys and Games
\.


--
-- Data for Name: category_item; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.category_item (category_id, product_id) FROM stdin;
1	1
1	2
1	3
1	4
1	5
1	6
1	7
1	8
1	9
1	10
1	11
1	12
1	13
1	14
1	15
1	16
1	17
1	18
1	19
1	20
2	21
2	22
2	23
2	24
2	25
2	26
2	27
2	28
2	29
2	30
2	31
2	32
2	33
2	34
2	35
2	36
2	37
2	38
2	39
2	40
3	41
3	42
3	43
3	44
3	45
3	46
3	47
3	48
3	49
3	50
3	51
3	52
3	53
3	54
3	55
3	56
3	57
3	58
3	59
3	60
4	61
4	62
4	63
4	64
4	65
4	66
4	67
4	68
4	69
4	70
4	71
4	72
4	73
4	74
4	75
4	76
4	77
4	78
4	79
4	80
5	81
5	82
5	83
5	84
5	85
5	86
5	87
5	88
5	89
5	90
5	91
5	92
5	93
5	94
5	95
5	96
5	97
5	98
5	99
5	100
6	101
6	102
6	103
6	104
6	105
6	106
6	107
6	108
6	109
6	110
6	111
6	112
6	113
6	114
6	115
6	116
6	117
6	118
6	119
6	120
7	121
7	122
7	123
7	124
7	125
7	126
7	127
7	128
7	129
7	130
7	131
7	132
7	133
7	134
7	135
7	136
7	137
7	138
7	139
7	140
8	141
8	142
8	143
8	144
8	145
8	146
8	147
8	148
8	149
8	150
8	151
8	152
8	153
8	154
8	155
8	156
8	157
8	158
8	159
8	160
9	161
9	162
9	163
9	164
9	165
9	166
9	167
9	168
9	169
9	170
9	171
9	172
9	173
9	174
9	175
9	176
9	177
9	178
9	179
9	180
10	181
10	182
10	183
10	184
10	185
10	186
10	187
10	188
10	189
10	190
10	191
10	192
10	193
10	194
10	195
10	196
10	197
10	198
10	199
10	200
11	201
11	202
11	203
11	204
11	205
11	206
11	207
11	208
11	209
11	210
11	211
11	212
11	213
11	214
11	215
11	216
11	217
11	218
11	219
11	220
12	221
12	222
12	223
12	224
12	225
12	226
12	227
12	228
12	229
12	230
12	231
12	232
12	233
12	234
12	235
12	236
12	237
12	238
12	239
12	240
13	241
13	242
13	243
13	244
13	245
13	246
13	247
13	248
13	249
13	250
13	251
13	252
13	253
13	254
13	255
13	256
13	257
13	258
13	259
13	260
14	261
14	262
14	263
14	264
14	265
14	266
14	267
14	268
14	269
14	270
14	271
14	272
14	273
14	274
14	275
14	276
14	277
14	278
14	279
14	280
15	281
15	282
15	283
15	284
15	285
15	286
15	287
15	288
15	289
15	290
15	291
15	292
15	293
15	294
15	295
15	296
15	297
15	298
15	299
15	300
16	301
16	302
16	303
16	304
16	305
16	306
16	307
16	308
16	309
16	310
16	311
16	312
16	313
16	314
16	315
16	316
16	317
16	318
16	319
16	320
17	321
17	322
17	323
17	324
17	325
17	326
17	327
17	328
17	329
17	330
17	331
17	332
17	333
17	334
17	335
17	336
17	337
17	338
17	339
17	340
18	341
18	342
18	343
18	344
18	345
18	346
18	347
18	348
18	349
18	350
18	351
18	352
18	353
18	354
18	355
18	356
18	357
18	358
18	359
18	360
19	361
19	362
19	363
19	364
19	365
19	366
19	367
19	368
19	369
19	370
19	371
19	372
19	373
19	374
19	375
19	376
19	377
19	378
19	379
19	380
20	381
20	382
20	383
20	384
20	385
20	386
20	387
20	388
20	389
20	390
20	391
20	392
20	393
20	394
20	395
20	396
20	397
20	398
20	399
20	400
\.


--
-- Data for Name: order_items; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.order_items (order_item_id, order_id, product_id, quantity, price_at_order, subtotal) FROM stdin;
\.


--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.orders (order_id, buyer_id, store_id, total_price, shipping_address, status, reject_reason, confirmed_at, delivery_time, received_at, created_at) FROM stdin;
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.products (product_id, store_id, product_name, description, price, stock, main_image_path, created_at, updated_at, deleted_at) FROM stdin;
1	5	Aqualogica Glow+ Dewy Sunscreen SPF 50 PA+++ For UVA/B & Blue Light Protection, for Glowing & Well Protected Skin, Cream, 50G	This is a generic description for Aqualogica Glow+ Dewy Sunscreen SPF 50 PA+++ For UVA/B & Blue Light Protection, for Glowing & Well Protected Skin, Cream, 50G.	65637	5	public/uploads/images/Aqualogica_Glow__Dewy_Sunscreen_SPF_50_PA____For_UVA_B___Blue_Light_Protection__for_Glowing___Well_Protected_Skin__Cream__50G.jpg	2025-11-01 17:07:42.718384	2025-11-01 17:07:42.718384	\N
2	15	MARVIK Soft Silicone Adjustable Band Strap Compatible for Oneplus Smart Band & Oppo Smart Band	This is a generic description for MARVIK Soft Silicone Adjustable Band Strap Compatible for Oneplus Smart Band & Oppo Smart Band.	46563	21	public/uploads/images/MARVIK_Soft_Silicone_Adjustable_Band_Strap_Compatible_for_Oneplus_Smart_Band___Oppo_Smart_Band.jpg	2025-11-01 17:07:42.773953	2025-11-01 17:07:42.773953	\N
3	20	108 Panchatantra Stories for Children (Illustrated) - Story Book for Kids - Moral Stories - Bedtime Stories - 3 Years to 1...	This is a generic description for 108 Panchatantra Stories for Children (Illustrated) - Story Book for Kids - Moral Stories - Bedtime Stories - 3 Years to 1....	23375	39	public/uploads/images/108_Panchatantra_Stories_for_Children__Illustrated____Story_Book_for_Kids___Moral_Stories___Bedtime_Stories___3_Years_to_1___.jpg	2025-11-01 17:07:42.835091	2025-11-01 17:07:42.835091	\N
4	27	Black and White and Blue: Adult Cinema From the Victorian Age to the VCR	This is a generic description for Black and White and Blue: Adult Cinema From the Victorian Age to the VCR.	6938	17	public/uploads/images/Black_and_White_and_Blue__Adult_Cinema_From_the_Victorian_Age_to_the_VCR.jpg	2025-11-01 17:07:42.897273	2025-11-01 17:07:42.897273	\N
5	2	SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB)	This is a generic description for SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB).	55913	25	public/uploads/images/SAFARI_15_Ltrs_Sea_Blue_Casual_School_College_Backpack__DAYPACKNEO15CBSEB_.jpg	2025-11-01 17:07:42.958599	2025-11-01 17:07:42.958599	\N
6	10	The Derma Co 1% Hyaluronic Sunscreen Aqua Ultra Light Gel with SPF 50 PA++++ For Broad Spectrum, UV A, UV B & Blue Light P...	This is a generic description for The Derma Co 1% Hyaluronic Sunscreen Aqua Ultra Light Gel with SPF 50 PA++++ For Broad Spectrum, UV A, UV B & Blue Light P....	83776	37	public/uploads/images/The_Derma_Co_1__Hyaluronic_Sunscreen_Aqua_Ultra_Light_Gel_with_SPF_50_PA_____For_Broad_Spectrum__UV_A__UV_B___Blue_Light_P___.jpg	2025-11-01 17:07:43.015373	2025-11-01 17:07:43.015373	\N
7	10	Noise ColorFit Pulse Grand Smart Watch with 1.69"(4.29cm) HD Display, 60 Sports Modes, 150 Watch Faces, Fast Charge, Spo2,...	This is a generic description for Noise ColorFit Pulse Grand Smart Watch with 1.69"(4.29cm) HD Display, 60 Sports Modes, 150 Watch Faces, Fast Charge, Spo2,....	242913	47	public/uploads/images/Noise_ColorFit_Pulse_Grand_Smart_Watch_with_1_69__4_29cm__HD_Display__60_Sports_Modes__150_Watch_Faces__Fast_Charge__Spo2____.jpg	2025-11-01 17:07:43.073618	2025-11-01 17:07:43.073618	\N
8	24	New Fastrack Reflex Beat+ 1.69” UltraVU Display|500 Nits Brightness|60 Sports Modes|24*7 Heart Rate Monitor|SpO2 Monitor|S...	This is a generic description for New Fastrack Reflex Beat+ 1.69” UltraVU Display|500 Nits Brightness|60 Sports Modes|24*7 Heart Rate Monitor|SpO2 Monitor|S....	316965	0	public/uploads/images/New_Fastrack_Reflex_Beat__1_69____UltraVU_Display_500_Nits_Brightness_60_Sports_Modes_24_7_Heart_Rate_Monitor_SpO2_Monitor_S___.jpg	2025-11-01 17:07:43.141578	2025-11-01 17:07:43.141578	\N
9	10	Soundproof Earmuffs, Anti-Noise Earmuffs Lightweight Compact Adjustment Foldable for Worker for for Shooter(Green)	This is a generic description for Soundproof Earmuffs, Anti-Noise Earmuffs Lightweight Compact Adjustment Foldable for Worker for for Shooter(Green).	676753	7	public/uploads/images/Soundproof_Earmuffs__Anti_Noise_Earmuffs_Lightweight_Compact_Adjustment_Foldable_for_Worker_for_for_Shooter_Green_.jpg	2025-11-01 17:07:43.1969	2025-11-01 17:07:43.1969	\N
10	27	ZORBES® Dust Cover for SONY PS5 Console, Dust Proof Cover Protective Case Anti Scratch Waterproof Case for Sony PlayStatio...	This is a generic description for ZORBES® Dust Cover for SONY PS5 Console, Dust Proof Cover Protective Case Anti Scratch Waterproof Case for Sony PlayStatio....	175593	47	public/uploads/images/ZORBES___Dust_Cover_for_SONY_PS5_Console__Dust_Proof_Cover_Protective_Case_Anti_Scratch_Waterproof_Case_for_Sony_PlayStatio___.jpg	2025-11-01 17:07:43.263884	2025-11-01 17:07:43.263884	\N
11	12	Phonic Reader (Illustrated) (Set of 6 Books) - Story Book for Kids - Bedtime Stories - 2 Years to 6 Years Old - Read Aloud...	This is a generic description for Phonic Reader (Illustrated) (Set of 6 Books) - Story Book for Kids - Bedtime Stories - 2 Years to 6 Years Old - Read Aloud....	28237	35	public/uploads/images/Phonic_Reader__Illustrated___Set_of_6_Books____Story_Book_for_Kids___Bedtime_Stories___2_Years_to_6_Years_Old___Read_Aloud___.jpg	2025-11-01 17:07:43.324374	2025-11-01 17:07:43.324374	\N
12	13	Brado Jewellery Multi Wearing Heart Necklace 4 Heart Magnetic Rose Gold Necklace Pendant Heart Toggle Necklace Diamond Wom...	This is a generic description for Brado Jewellery Multi Wearing Heart Necklace 4 Heart Magnetic Rose Gold Necklace Pendant Heart Toggle Necklace Diamond Wom....	34969	24	public/uploads/images/Brado_Jewellery_Multi_Wearing_Heart_Necklace_4_Heart_Magnetic_Rose_Gold_Necklace_Pendant_Heart_Toggle_Necklace_Diamond_Wom___.jpg	2025-11-01 17:07:43.377988	2025-11-01 17:07:43.377988	\N
13	13	Skybags Brat Black 46 Cms Casual Backpack	This is a generic description for Skybags Brat Black 46 Cms Casual Backpack.	123233	43	public/uploads/images/Skybags_Brat_Black_46_Cms_Casual_Backpack.jpg	2025-11-01 17:07:43.433067	2025-11-01 17:07:43.433067	\N
14	26	Amazon Brand - Solimo 3 Ply Toilet Paper/Tissue Roll - 12 Rolls (160 Pulls Per Roll)	This is a generic description for Amazon Brand - Solimo 3 Ply Toilet Paper/Tissue Roll - 12 Rolls (160 Pulls Per Roll).	54043	48	public/uploads/images/Amazon_Brand___Solimo_3_Ply_Toilet_Paper_Tissue_Roll___12_Rolls__160_Pulls_Per_Roll_.jpg	2025-11-01 17:07:43.489017	2025-11-01 17:07:43.489017	\N
15	3	NAPA HIDE Tan Crunch Leather Wallet for Men	This is a generic description for NAPA HIDE Tan Crunch Leather Wallet for Men.	55913	47	public/uploads/images/NAPA_HIDE_Tan_Crunch_Leather_Wallet_for_Men.jpg	2025-11-01 17:07:43.543635	2025-11-01 17:07:43.543635	\N
16	15	Polyester Bag, Lightweight Backpack Bag Handbag Home Storage Tool for Birthdays(AA801)	This is a generic description for Polyester Bag, Lightweight Backpack Bag Handbag Home Storage Tool for Birthdays(AA801).	503778	23	public/uploads/images/Polyester_Bag__Lightweight_Backpack_Bag_Handbag_Home_Storage_Tool_for_Birthdays_AA801_.jpg	2025-11-01 17:07:43.596584	2025-11-01 17:07:43.596584	\N
17	28	Philips GC1905 1440-Watt Steam Iron with Spray (Blue)	This is a generic description for Philips GC1905 1440-Watt Steam Iron with Spray (Blue).	317713	31	public/uploads/images/Philips_GC1905_1440_Watt_Steam_Iron_with_Spray__Blue_.jpg	2025-11-01 17:07:43.648899	2025-11-01 17:07:43.648899	\N
18	30	TIMEWEAR Analog Day Date Functioning Stainless Steel Chain Watch for Men	This is a generic description for TIMEWEAR Analog Day Date Functioning Stainless Steel Chain Watch for Men.	59653	34	public/uploads/images/TIMEWEAR_Analog_Day_Date_Functioning_Stainless_Steel_Chain_Watch_for_Men.jpg	2025-11-01 17:07:43.705187	2025-11-01 17:07:43.705187	\N
114	19	crocs Unisex-Adult Literide 360 Clog Tpk Clog	This is a generic description for crocs Unisex-Adult Literide 360 Clog Tpk Clog.	650199	13	public/uploads/images/crocs_Unisex_Adult_Literide_360_Clog_Tpk_Clog.jpg	2025-11-01 17:07:57.96969	2025-11-01 17:07:57.96969	\N
19	10	Jumbo Colouring Book - Activity Colouring Book for 3 to 5 years old kids - Gift to children for painting, drawing and colo...	This is a generic description for Jumbo Colouring Book - Activity Colouring Book for 3 to 5 years old kids - Gift to children for painting, drawing and colo....	18326	0	public/uploads/images/Jumbo_Colouring_Book___Activity_Colouring_Book_for_3_to_5_years_old_kids___Gift_to_children_for_painting__drawing_and_colo___.jpg	2025-11-01 17:07:43.760923	2025-11-01 17:07:43.760923	\N
20	5	Cetaphil Face Wash Gentle Skin Cleanser for Dry to Normal, Sensitive Skin, 125 ml Hydrating Face Wash with Niacinamide, Vi...	This is a generic description for Cetaphil Face Wash Gentle Skin Cleanser for Dry to Normal, Sensitive Skin, 125 ml Hydrating Face Wash with Niacinamide, Vi....	52921	0	public/uploads/images/Cetaphil_Face_Wash_Gentle_Skin_Cleanser_for_Dry_to_Normal__Sensitive_Skin__125_ml_Hydrating_Face_Wash_with_Niacinamide__Vi___.jpg	2025-11-01 17:07:43.816398	2025-11-01 17:07:43.816398	\N
21	13	AmazonBasics High Speed 55 Watt Oscillating Pedestal Fan, 400mm Sweep Length, White (Without Remote)	This is a generic description for AmazonBasics High Speed 55 Watt Oscillating Pedestal Fan, 400mm Sweep Length, White (Without Remote).	392513	44	public/uploads/images/AmazonBasics_High_Speed_55_Watt_Oscillating_Pedestal_Fan__400mm_Sweep_Length__White__Without_Remote_.jpg	2025-11-01 17:07:51.315016	2025-11-01 17:07:51.315016	\N
22	2	Farberware Mini Blender Fruit Mixer Machine Portable Electric Juicer grinder Cup 380ML Personal Blender Smoothie Maker USB...	This is a generic description for Farberware Mini Blender Fruit Mixer Machine Portable Electric Juicer grinder Cup 380ML Personal Blender Smoothie Maker USB....	93313	7	public/uploads/images/Farberware_Mini_Blender_Fruit_Mixer_Machine_Portable_Electric_Juicer_grinder_Cup_380ML_Personal_Blender_Smoothie_Maker_USB___.jpg	2025-11-01 17:07:51.404351	2025-11-01 17:07:51.404351	\N
23	11	PHILIPS Handheld Garment Steamer STH3000/20 - Compact & Foldable, Convenient Vertical Steaming, 1000 Watt Quick Heat Up, u...	This is a generic description for PHILIPS Handheld Garment Steamer STH3000/20 - Compact & Foldable, Convenient Vertical Steaming, 1000 Watt Quick Heat Up, u....	747065	21	public/uploads/images/PHILIPS_Handheld_Garment_Steamer_STH3000_20___Compact___Foldable__Convenient_Vertical_Steaming__1000_Watt_Quick_Heat_Up__u___.jpg	2025-11-01 17:07:51.511878	2025-11-01 17:07:51.511878	\N
24	17	Cookwell Bullet Mixer Grinder (5 Jars, 3 Blades, Silver)	This is a generic description for Cookwell Bullet Mixer Grinder (5 Jars, 3 Blades, Silver).	463573	48	public/uploads/images/Cookwell_Bullet_Mixer_Grinder__5_Jars__3_Blades__Silver_.jpg	2025-11-01 17:07:51.590002	2025-11-01 17:07:51.590002	\N
25	12	Bajaj ATX 4 750-Watt Pop-up Toaster, 2-Slice Automatic Pop up Toaster with Dust Cover & Slide Out Crumb Tray, 6-Level Brow...	This is a generic description for Bajaj ATX 4 750-Watt Pop-up Toaster, 2-Slice Automatic Pop up Toaster with Dust Cover & Slide Out Crumb Tray, 6-Level Brow....	280313	41	public/uploads/images/Bajaj_ATX_4_750_Watt_Pop_up_Toaster___2_Slice_Automatic_Pop_up_Toaster_with_Dust_Cover___Slide_Out_Crumb_Tray__6_Level_Brow___.jpg	2025-11-01 17:07:51.671766	2025-11-01 17:07:51.671766	\N
26	19	HUL Pureit Germkill kit for Classic 23 L water purifier - 3000 L Capacity	This is a generic description for HUL Pureit Germkill kit for Classic 23 L water purifier - 3000 L Capacity.	4613	42	public/uploads/images/HUL_Pureit_Germkill_kit_for_Classic_23_L_water_purifier___3000_L_Capacity.jpg	2025-11-01 17:07:51.744812	2025-11-01 17:07:51.744812	\N
27	8	KENT 16069 Super Egg Boiler 400 Watts | Boils Upto 6 Eggs at a Time | 3 Boiling Modes | Stainless Steel Body and Heating P...	This is a generic description for KENT 16069 Super Egg Boiler 400 Watts | Boils Upto 6 Eggs at a Time | 3 Boiling Modes | Stainless Steel Body and Heating P....	208505	23	public/uploads/images/KENT_16069_Super_Egg_Boiler_400_Watts___Boils_Upto_6_Eggs_at_a_Time___3_Boiling_Modes___Stainless_Steel_Body_and_Heating_P___.jpg	2025-11-01 17:07:51.860061	2025-11-01 17:07:51.860061	\N
28	5	HUL Pureit Germkill kit for Classic 23 L water purifier - 1500 L Capacity	This is a generic description for HUL Pureit Germkill kit for Classic 23 L water purifier - 1500 L Capacity.	3406	37	public/uploads/images/HUL_Pureit_Germkill_kit_for_Classic_23_L_water_purifier___1500_L_Capacity.jpg	2025-11-01 17:07:51.933157	2025-11-01 17:07:51.933157	\N
29	24	Bajaj Immersion Rod Water Heater 1500 Watts, Silver	This is a generic description for Bajaj Immersion Rod Water Heater 1500 Watts, Silver.	100793	16	public/uploads/images/Bajaj_Immersion_Rod_Water_Heater_1500_Watts__Silver.jpg	2025-11-01 17:07:52.003882	2025-11-01 17:07:52.003882	\N
30	20	APTODEN Electric Handheld Milk Wand Mixer Frother for Latte Coffee Hot Milk, Frother for Coffee, Egg Beater, Hand Blender,...	This is a generic description for APTODEN Electric Handheld Milk Wand Mixer Frother for Latte Coffee Hot Milk, Frother for Coffee, Egg Beater, Hand Blender,....	61523	11	public/uploads/images/APTODEN_Electric_Handheld_Milk_Wand_Mixer_Frother_for_Latte_Coffee_Hot_Milk__Frother_for_Coffee__Egg_Beater__Hand_Blender____.jpg	2025-11-01 17:07:52.110987	2025-11-01 17:07:52.110987	\N
31	5	KENT 16052 Elegant Electric Glass Kettle 1.8L 2000 W | Blue LED Illumination | Borosilicate Glass Body | Boil Drying Prote...	This is a generic description for KENT 16052 Elegant Electric Glass Kettle 1.8L 2000 W | Blue LED Illumination | Borosilicate Glass Body | Boil Drying Prote....	226644	29	public/uploads/images/KENT_16052_Elegant_Electric_Glass_Kettle_1_8L_2000_W___Blue_LED_Illumination___Borosilicate_Glass_Body___Boil_Drying_Prote___.jpg	2025-11-01 17:07:52.217817	2025-11-01 17:07:52.217817	\N
32	30	The Earth Store Handheld Coffee Frother Electric Milk Frother for Lattes Shakes Mini Foamer for Cappuccino, Frappe, Match...	This is a generic description for The Earth Store Handheld Coffee Frother Electric Milk Frother for Lattes Shakes Mini Foamer for Cappuccino, Frappe, Match....	42075	47	public/uploads/images/The_Earth_Store_Handheld_Coffee_Frother_Electric_Milk_Frother_for_Lattes_Shakes_Mini_Foamer_for_Cappuccino__Frappe__Match___.jpg	2025-11-01 17:07:52.290768	2025-11-01 17:07:52.290768	\N
33	29	LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	This is a generic description for LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio....	8693630	6	public/uploads/images/LG_1_5_Ton_5_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-11-01 17:07:52.341227	2025-11-01 17:07:52.341227	\N
34	23	ACTIVA 1200 MM HIGH SPEED 390 RPM BEE APPROVED 5 STAR RATED APSRA CEILING FAN BROWN 2 Years Warranty	This is a generic description for ACTIVA 1200 MM HIGH SPEED 390 RPM BEE APPROVED 5 STAR RATED APSRA CEILING FAN BROWN 2 Years Warranty.	205513	20	public/uploads/images/ACTIVA_1200_MM_HIGH_SPEED_390_RPM_BEE_APPROVED_5_STAR_RATED_APSRA_CEILING_FAN_BROWN_2_Years_Warranty.jpg	2025-11-01 17:07:52.41117	2025-11-01 17:07:52.41117	\N
35	6	Kuber Industries Multipurpose Refrigerator Drawer Mat|Circle Design & Water Proof PVC Material|Size-48 cm x 33 cm ,Pack of...	This is a generic description for Kuber Industries Multipurpose Refrigerator Drawer Mat|Circle Design & Water Proof PVC Material|Size-48 cm x 33 cm ,Pack of....	32912	35	public/uploads/images/Kuber_Industries_Multipurpose_Refrigerator_Drawer_Mat_Circle_Design___Water_Proof_PVC_Material_Size_48_cm_x_33_cm__Pack_of___.jpg	2025-11-01 17:07:52.484393	2025-11-01 17:07:52.484393	\N
36	7	Samsung 253 L 3 Star with Inverter Double Door Refrigerator (RT28A3453S8/HL, Elegant Inox)- 2022 Model	This is a generic description for Samsung 253 L 3 Star with Inverter Double Door Refrigerator (RT28A3453S8/HL, Elegant Inox)- 2022 Model.	4673130	46	public/uploads/images/Samsung_253_L_3_Star_with_Inverter_Double_Door_Refrigerator__RT28A3453S8_HL__Elegant_Inox___2022_Model.jpg	2025-11-01 17:07:52.556666	2025-11-01 17:07:52.556666	\N
37	13	Candes Star 1200mm/48 inch High Speed Anti-dust Decorative 5 Star Rated Ceiling Fan 405 RPM with 2 Yrs Warranty (Coffee Br...	This is a generic description for Candes Star 1200mm/48 inch High Speed Anti-dust Decorative 5 Star Rated Ceiling Fan 405 RPM with 2 Yrs Warranty (Coffee Br....	242913	24	public/uploads/images/Candes_Star_1200mm_48_inch_High_Speed_Anti_dust_Decorative_5_Star_Rated_Ceiling_Fan_405_RPM_with_2_Yrs_Warranty__Coffee_Br___.jpg	2025-11-01 17:07:52.629774	2025-11-01 17:07:52.629774	\N
38	22	Prestige Hard Anodised Aluminium Plus Cookware Induction Base Roti Tawa, 22.5cm, Black	This is a generic description for Prestige Hard Anodised Aluminium Plus Cookware Induction Base Roti Tawa, 22.5cm, Black.	126225	41	public/uploads/images/Prestige_Hard_Anodised_Aluminium_Plus_Cookware_Induction_Base_Roti_Tawa__22_5cm__Black.jpg	2025-11-01 17:07:52.702492	2025-11-01 17:07:52.702492	\N
39	5	LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,...	This is a generic description for LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,....	6449630	35	public/uploads/images/LG_1_Ton_4_Star_Ai_Dual_Inverter_Split_Ac__Copper__Super_Convertible_6_In_1_Cooling__Hd_Filter_With_Anti_Virus_Protection____.jpg	2025-11-01 17:07:52.756181	2025-11-01 17:07:52.756181	\N
40	4	Samsung 183 L 2 Star Inverter Direct-Cool Single Door Refrigerator (RR20C2412GS/NL, Gray Silver)	This is a generic description for Samsung 183 L 2 Star Inverter Direct-Cool Single Door Refrigerator (RR20C2412GS/NL, Gray Silver).	2522630	43	public/uploads/images/Samsung_183_L_2_Star_Inverter_Direct_Cool_Single_Door_Refrigerator__RR20C2412GS_NL__Gray_Silver_.jpg	2025-11-01 17:07:52.827676	2025-11-01 17:07:52.827676	\N
41	11	EIO New Born Baby Gift Set -13 Piecess (Pink)	This is a generic description for EIO New Born Baby Gift Set -13 Piecess (Pink).	121363	31	public/uploads/images/EIO_New_Born_Baby_Gift_Set__13_Piecess__Pink_.jpg	2025-11-01 17:07:52.883651	2025-11-01 17:07:52.883651	\N
42	28	exciting Lives - Vintage Motorbike Pocket Watch Keychain - Gift for Birthday, Anniversary - for Brother, Boyfriend, Friend...	This is a generic description for exciting Lives - Vintage Motorbike Pocket Watch Keychain - Gift for Birthday, Anniversary - for Brother, Boyfriend, Friend....	90695	6	public/uploads/images/exciting_Lives___Vintage_Motorbike_Pocket_Watch_Keychain___Gift_for_Birthday__Anniversary___for_Brother__Boyfriend__Friend___.jpg	2025-11-01 17:07:52.943281	2025-11-01 17:07:52.943281	\N
43	20	Jewel string by Bk arts Evil Eye Baby Nazaria adjustable (1pair) Size for newborn baby to 3 year child girl boy (unisex) n...	This is a generic description for Jewel string by Bk arts Evil Eye Baby Nazaria adjustable (1pair) Size for newborn baby to 3 year child girl boy (unisex) n....	46563	20	public/uploads/images/Jewel_string_by_Bk_arts_Evil_Eye_Baby_Nazaria_adjustable__1pair__Size_for_newborn_baby_to_3_year_child_girl_boy__unisex__n___.jpg	2025-11-01 17:07:53.011371	2025-11-01 17:07:53.011371	\N
44	27	Superminis Unisex-baby's Bootie	This is a generic description for Superminis Unisex-baby's Bootie.	65450	36	public/uploads/images/Superminis_Unisex_baby_s_Bootie.jpg	2025-11-01 17:07:53.068093	2025-11-01 17:07:53.068093	\N
45	15	My Newborn Baby Mittens Caps Gloves and Booty Combo Set - Pair of 3 (Assorted Colours, 0-3 Months) | Unisex Booty Set | Du...	This is a generic description for My Newborn Baby Mittens Caps Gloves and Booty Combo Set - Pair of 3 (Assorted Colours, 0-3 Months) | Unisex Booty Set | Du....	55913	15	public/uploads/images/My_Newborn_Baby_Mittens_Caps_Gloves_and_Booty_Combo_Set___Pair_of_3__Assorted_Colours__0_3_Months____Unisex_Booty_Set___Du___.jpg	2025-11-01 17:07:53.123795	2025-11-01 17:07:53.123795	\N
46	1	DHRUVS COLLECTION 92.5 Pure Silver Black Beads Crystal Nazariya Bracelet for Baby Boys & Girls - Set of 2	This is a generic description for DHRUVS COLLECTION 92.5 Pure Silver Black Beads Crystal Nazariya Bracelet for Baby Boys & Girls - Set of 2.	82280	18	public/uploads/images/DHRUVS_COLLECTION_92_5_Pure_Silver_Black_Beads_Crystal_Nazariya_Bracelet_for_Baby_Boys___Girls___Set_of_2.jpg	2025-11-01 17:07:53.178943	2025-11-01 17:07:53.178943	\N
47	3	Bold N Elegant - Be Bold Inside & Elegant Outside Kid's Cotton T-Shirt	This is a generic description for Bold N Elegant - Be Bold Inside & Elegant Outside Kid's Cotton T-Shirt.	102663	49	public/uploads/images/Bold_N_Elegant___Be_Bold_Inside___Elegant_Outside_Kid_s_Cotton_T_Shirt.jpg	2025-11-01 17:07:53.229968	2025-11-01 17:07:53.229968	\N
48	19	NPRC Unisex Wool Cap (436_Multicolor_M)	This is a generic description for NPRC Unisex Wool Cap (436_Multicolor_M).	27863	50	public/uploads/images/NPRC_Unisex_Wool_Cap__436_Multicolor_M_.jpg	2025-11-01 17:07:53.289882	2025-11-01 17:07:53.289882	\N
49	19	SooWoo® Boy’s Anti-Skid Grip Cotton Socks	This is a generic description for SooWoo® Boy’s Anti-Skid Grip Cotton Socks.	130713	6	public/uploads/images/SooWoo___Boy___s_Anti_Skid_Grip_Cotton_Socks.jpg	2025-11-01 17:07:53.347834	2025-11-01 17:07:53.347834	\N
50	5	Coolz Kids Chu-Chu Sound Musical First Walking Sandals C-06 for Baby Boys and Baby Girls Age 12-24 Months	This is a generic description for Coolz Kids Chu-Chu Sound Musical First Walking Sandals C-06 for Baby Boys and Baby Girls Age 12-24 Months.	65263	36	public/uploads/images/Coolz_Kids_Chu_Chu_Sound_Musical_First_Walking_Sandals_C_06_for_Baby_Boys_and_Baby_Girls_Age_12_24_Months.jpg	2025-11-01 17:07:53.400625	2025-11-01 17:07:53.400625	\N
51	27	vaghbhatt baby hair band Multi-Colour Nylon Lace Head Band For Girls, Hairbands, Ribbon Boutique, Elastic Bow Bowknot for ...	This is a generic description for vaghbhatt baby hair band Multi-Colour Nylon Lace Head Band For Girls, Hairbands, Ribbon Boutique, Elastic Bow Bowknot for ....	55913	26	public/uploads/images/vaghbhatt_baby_hair_band_Multi_Colour_Nylon_Lace_Head_Band_For_Girls__Hairbands__Ribbon_Boutique__Elastic_Bow_Bowknot_for____.jpg	2025-11-01 17:07:53.454186	2025-11-01 17:07:53.454186	\N
52	14	LuvLap 100% Cotton Baby Caps, Mittens and Booties Combo Set for 0-6 Months - Pack of 2 (Assorted)	This is a generic description for LuvLap 100% Cotton Baby Caps, Mittens and Booties Combo Set for 0-6 Months - Pack of 2 (Assorted).	7505	19	public/uploads/images/LuvLap_100__Cotton_Baby_Caps__Mittens_and_Booties_Combo_Set_for_0_6_Months___Pack_of_2__Assorted_.jpg	2025-11-01 17:07:53.506964	2025-11-01 17:07:53.506964	\N
53	1	Kids Fitness Tracker Watch for Girls Boys, Digital Watch with Alarm Clock, Stopwatch, Sleep Monitor, No App Sport Watches ...	This is a generic description for Kids Fitness Tracker Watch for Girls Boys, Digital Watch with Alarm Clock, Stopwatch, Sleep Monitor, No App Sport Watches ....	790449	0	public/uploads/images/Kids_Fitness_Tracker_Watch_for_Girls_Boys__Digital_Watch_with_Alarm_Clock__Stopwatch__Sleep_Monitor__No_App_Sport_Watches____.jpg	2025-11-01 17:07:53.559158	2025-11-01 17:07:53.559158	\N
54	2	CHIU Chu-Chu Black Shoes with Double Strap for Baby Boys & Baby Girls	This is a generic description for CHIU Chu-Chu Black Shoes with Double Strap for Baby Boys & Baby Girls.	55726	36	public/uploads/images/CHIU_Chu_Chu_Black_Shoes_with_Double_Strap_for_Baby_Boys___Baby_Girls.jpg	2025-11-01 17:07:53.611967	2025-11-01 17:07:53.611967	\N
55	2	Wearville New Born Baby Boy's & Baby Girls jabla Clothing Top Set(Multicolored),Pack of 10	This is a generic description for Wearville New Born Baby Boy's & Baby Girls jabla Clothing Top Set(Multicolored),Pack of 10.	93313	26	public/uploads/images/Wearville_New_Born_Baby_Boy_s___Baby_Girls_jabla_Clothing_Top_Set_Multicolored__Pack_of_10.jpg	2025-11-01 17:07:53.666955	2025-11-01 17:07:53.666955	\N
56	5	DHRUVS COLLECTION Exclusive BIS Hallmarked 925 Pure Silver Evil Eye Baby Nazariya Bracelets With Black Crystal & Silver Be...	This is a generic description for DHRUVS COLLECTION Exclusive BIS Hallmarked 925 Pure Silver Evil Eye Baby Nazariya Bracelets With Black Crystal & Silver Be....	87329	7	public/uploads/images/DHRUVS_COLLECTION_Exclusive_BIS_Hallmarked_925_Pure_Silver_Evil_Eye_Baby_Nazariya_Bracelets_With_Black_Crystal___Silver_Be___.jpg	2025-11-01 17:07:53.71684	2025-11-01 17:07:53.71684	\N
57	2	Luv Lap Liquid Cleanser, Anti-Bacterial, Food Grade, For Baby Bottles, Accessories and Vegetables, 1.5ltr	This is a generic description for Luv Lap Liquid Cleanser, Anti-Bacterial, Food Grade, For Baby Bottles, Accessories and Vegetables, 1.5ltr.	95183	7	public/uploads/images/Luv_Lap_Liquid_Cleanser__Anti_Bacterial__Food_Grade__For_Baby_Bottles__Accessories_and_Vegetables__1_5ltr.jpg	2025-11-01 17:07:53.768888	2025-11-01 17:07:53.768888	\N
58	25	CUTEABLY unisex-baby Multicolored Booties - 6 Months (Set of 2 Pairs)	This is a generic description for CUTEABLY unisex-baby Multicolored Booties - 6 Months (Set of 2 Pairs).	52173	25	public/uploads/images/CUTEABLY_unisex_baby_Multicolored_Booties___6_Months__Set_of_2_Pairs_.jpg	2025-11-01 17:07:53.821721	2025-11-01 17:07:53.821721	\N
59	19	DKNY Unisex-Child Stassi Menia (Little Big Kid) Platform	This is a generic description for DKNY Unisex-Child Stassi Menia (Little Big Kid) Platform.	5525	29	public/uploads/images/DKNY_Unisex_Child_Stassi_Menia__Little_Big_Kid__Platform.jpg	2025-11-01 17:07:53.874316	2025-11-01 17:07:53.874316	\N
60	22	Li'l Cupid Regular Fit Hooded Fleece Sweatshirt for Kids Boys & Girls	This is a generic description for Li'l Cupid Regular Fit Hooded Fleece Sweatshirt for Kids Boys & Girls.	140063	21	public/uploads/images/Li_l_Cupid_Regular_Fit_Hooded_Fleece_Sweatshirt_for_Kids_Boys___Girls.jpg	2025-11-01 17:07:53.926861	2025-11-01 17:07:53.926861	\N
61	18	Skybags Brat Black 46 Cms Casual Backpack	This is a generic description for Skybags Brat Black 46 Cms Casual Backpack.	123233	17	public/uploads/images/Skybags_Brat_Black_46_Cms_Casual_Backpack.jpg	2025-11-01 17:07:53.980417	2025-11-01 17:07:53.980417	\N
62	6	SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB)	This is a generic description for SAFARI 15 Ltrs Sea Blue Casual/School/College Backpack (DAYPACKNEO15CBSEB).	55913	18	public/uploads/images/SAFARI_15_Ltrs_Sea_Blue_Casual_School_College_Backpack__DAYPACKNEO15CBSEB_.jpg	2025-11-01 17:07:54.036935	2025-11-01 17:07:54.036935	\N
63	7	Wesley Milestone 2.0 Casual Waterproof Laptop Backpack/Office Bag/School Bag/College Bag/Business Bag/Travel Backpack (Dim...	This is a generic description for Wesley Milestone 2.0 Casual Waterproof Laptop Backpack/Office Bag/School Bag/College Bag/Business Bag/Travel Backpack (Dim....	105655	24	public/uploads/images/Wesley_Milestone_2_0_Casual_Waterproof_Laptop_Backpack_Office_Bag_School_Bag_College_Bag_Business_Bag_Travel_Backpack__Dim___.jpg	2025-11-01 17:07:54.089328	2025-11-01 17:07:54.089328	\N
64	29	Gear Aspire 30L Water Restant Office Laptop Bag/Backpack for Men/Women/(Black)	This is a generic description for Gear Aspire 30L Water Restant Office Laptop Bag/Backpack for Men/Women/(Black).	211497	11	public/uploads/images/Gear_Aspire_30L_Water_Restant_Office_Laptop_Bag_Backpack_for_Men_Women__Black_.jpg	2025-11-01 17:07:54.166689	2025-11-01 17:07:54.166689	\N
65	9	Genie Iridescence School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy Coll...	This is a generic description for Genie Iridescence School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy Coll....	168113	34	public/uploads/images/Genie_Iridescence_School_Bag_for_Girls__17_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_Coll___.jpg	2025-11-01 17:07:54.223786	2025-11-01 17:07:54.223786	\N
66	6	FUR JADEN Anti Theft Number Lock Backpack Bag with 15.6 Inch Laptop Compartment, USB Charging Port & Organizer Pocket for ...	This is a generic description for FUR JADEN Anti Theft Number Lock Backpack Bag with 15.6 Inch Laptop Compartment, USB Charging Port & Organizer Pocket for ....	128843	6	public/uploads/images/FUR_JADEN_Anti_Theft_Number_Lock_Backpack_Bag_with_15_6_Inch_Laptop_Compartment__USB_Charging_Port___Organizer_Pocket_for____.jpg	2025-11-01 17:07:54.276729	2025-11-01 17:07:54.276729	\N
67	4	Safari Hitech 35 Ltrs Water Resistant Backpack - Blue, L (Hitech19Cbblu)	This is a generic description for Safari Hitech 35 Ltrs Water Resistant Backpack - Blue, L (Hitech19Cbblu).	186813	12	public/uploads/images/Safari_Hitech_35_Ltrs_Water_Resistant_Backpack___Blue__L__Hitech19Cbblu_.jpg	2025-11-01 17:07:54.331297	2025-11-01 17:07:54.331297	\N
68	28	Half Moon 35 L Waterproof Laptop College School Office Bag Backpack for Men Women Boys Girls with 15.6 inch Padded Laptop ...	This is a generic description for Half Moon 35 L Waterproof Laptop College School Office Bag Backpack for Men Women Boys Girls with 15.6 inch Padded Laptop ....	128843	16	public/uploads/images/Half_Moon_35_L_Waterproof_Laptop_College_School_Office_Bag_Backpack_for_Men_Women_Boys_Girls_with_15_6_inch_Padded_Laptop____.jpg	2025-11-01 17:07:54.382879	2025-11-01 17:07:54.382879	\N
69	28	Gear CarryOn 16L Foldable Water Resistant School Bag//Backpack/College Bag for Men/Women - Blue Black	This is a generic description for Gear CarryOn 16L Foldable Water Resistant School Bag//Backpack/College Bag for Men/Women - Blue Black.	35343	19	public/uploads/images/Gear_CarryOn_16L_Foldable_Water_Resistant_School_Bag__Backpack_College_Bag_for_Men_Women___Blue_Black.jpg	2025-11-01 17:07:54.437941	2025-11-01 17:07:54.437941	\N
70	28	American Tourister VALEX BLUE LAPTOP BACKPACK 28 Ltrs,Volume, LAPTOP COMPARTMENT, BOTTLE POCKET, FRONT ORGANIZER	This is a generic description for American Tourister VALEX BLUE LAPTOP BACKPACK 28 Ltrs,Volume, LAPTOP COMPARTMENT, BOTTLE POCKET, FRONT ORGANIZER.	242913	32	public/uploads/images/American_Tourister_VALEX_BLUE_LAPTOP_BACKPACK_28_Ltrs_Volume__LAPTOP_COMPARTMENT__BOTTLE_POCKET__FRONT_ORGANIZER.jpg	2025-11-01 17:07:54.489604	2025-11-01 17:07:54.489604	\N
71	29	Genie Glitter Backpack for Women - 3 compartments, Laptop Bags for Girls, Stylish and Trendy College Backpacks for Girls, ...	This is a generic description for Genie Glitter Backpack for Women - 3 compartments, Laptop Bags for Girls, Stylish and Trendy College Backpacks for Girls, ....	205513	10	public/uploads/images/Genie_Glitter_Backpack_for_Women___3_compartments__Laptop_Bags_for_Girls__Stylish_and_Trendy_College_Backpacks_for_Girls_____.jpg	2025-11-01 17:07:54.556964	2025-11-01 17:07:54.556964	\N
72	13	Safari 15 Ltrs Cherry Red Casual/School/College Backpack (DAYPACKNEO15CBCRE)	This is a generic description for Safari 15 Ltrs Cherry Red Casual/School/College Backpack (DAYPACKNEO15CBCRE).	55913	34	public/uploads/images/Safari_15_Ltrs_Cherry_Red_Casual_School_College_Backpack__DAYPACKNEO15CBCRE_.jpg	2025-11-01 17:07:54.609208	2025-11-01 17:07:54.609208	\N
73	5	American Tourister 32 Ltrs Blue Casual Backpack (AMT FIZZ SCH BAG 02 - BLUE)	This is a generic description for American Tourister 32 Ltrs Blue Casual Backpack (AMT FIZZ SCH BAG 02 - BLUE).	205513	45	public/uploads/images/American_Tourister_32_Ltrs_Blue_Casual_Backpack__AMT_FIZZ_SCH_BAG_02___BLUE_.jpg	2025-11-01 17:07:54.665427	2025-11-01 17:07:54.665427	\N
74	17	ADISA 15.6 inch Laptop Backpack Office Bag College Travel Back Pack 32 Ltrs (z-Navy Blue)	This is a generic description for ADISA 15.6 inch Laptop Backpack Office Bag College Travel Back Pack 32 Ltrs (z-Navy Blue).	93313	50	public/uploads/images/ADISA_15_6_inch_Laptop_Backpack_Office_Bag_College_Travel_Back_Pack_32_Ltrs__z_Navy_Blue_.jpg	2025-11-01 17:07:54.732284	2025-11-01 17:07:54.732284	\N
75	29	Skybags Brat Sea Green 46 Cms Casual Backpack	This is a generic description for Skybags Brat Sea Green 46 Cms Casual Backpack.	123233	45	public/uploads/images/Skybags_Brat_Sea_Green_46_Cms_Casual_Backpack.jpg	2025-11-01 17:07:54.790369	2025-11-01 17:07:54.790369	\N
76	7	Zipline Unisex casual polyester 36 L Backpack School Bag Women Men Boys Girls children Daypack College Bag Book School Spo...	This is a generic description for Zipline Unisex casual polyester 36 L Backpack School Bag Women Men Boys Girls children Daypack College Bag Book School Spo....	157641	42	public/uploads/images/Zipline_Unisex_casual_polyester_36_L_Backpack_School_Bag_Women_Men_Boys_Girls_children_Daypack_College_Bag_Book_School_Spo___.jpg	2025-11-01 17:07:54.845173	2025-11-01 17:07:54.845173	\N
77	12	Genie Spray School Bag for Girls, 19 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College Ba...	This is a generic description for Genie Spray School Bag for Girls, 19 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College Ba....	186813	32	public/uploads/images/Genie_Spray_School_Bag_for_Girls__19_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_College_Ba___.jpg	2025-11-01 17:07:54.900156	2025-11-01 17:07:54.900156	\N
78	23	Mi Step Out 12 L Mini Backpack (Small Size, Dark Blue, Water Repellant)	This is a generic description for Mi Step Out 12 L Mini Backpack (Small Size, Dark Blue, Water Repellant).	55913	7	public/uploads/images/Mi_Step_Out_12_L_Mini_Backpack__Small_Size__Dark_Blue__Water_Repellant_.jpg	2025-11-01 17:07:54.954261	2025-11-01 17:07:54.954261	\N
79	30	Genie Camellia School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College...	This is a generic description for Genie Camellia School Bag for Girls, 17 inch Backpack for Women, 3 compartments Water Resistant Stylish and Trendy College....	171105	44	public/uploads/images/Genie_Camellia_School_Bag_for_Girls__17_inch_Backpack_for_Women__3_compartments_Water_Resistant_Stylish_and_Trendy_College___.jpg	2025-11-01 17:07:55.005881	2025-11-01 17:07:55.005881	\N
80	18	FATMUG Laptop Bag For Men - Convertible Backpack For Office And Travel (Dark Grey,Oxford Fabric)	This is a generic description for FATMUG Laptop Bag For Men - Convertible Backpack For Office And Travel (Dark Grey,Oxford Fabric).	280313	28	public/uploads/images/FATMUG_Laptop_Bag_For_Men___Convertible_Backpack_For_Office_And_Travel__Dark_Grey_Oxford_Fabric_.jpg	2025-11-01 17:07:55.059002	2025-11-01 17:07:55.059002	\N
81	4	Electronic Spices 2.75 Inch 4ω (Ohm) 400w Max Power Dome Tweeter Speaker	This is a generic description for Electronic Spices 2.75 Inch 4ω (Ohm) 400w Max Power Dome Tweeter Speaker.	24123	31	public/uploads/images/Electronic_Spices_2_75_Inch_4____Ohm__400w_Max_Power_Dome_Tweeter_Speaker.jpg	2025-11-01 17:07:55.125287	2025-11-01 17:07:55.125287	\N
82	11	ZQWINT Bluetooth Car Adapter, Mini USB Bluetooth 5.0 Transmitter Receiver Wireless 3.5mm Aux Jack Adapter Hands-Free Car K...	This is a generic description for ZQWINT Bluetooth Car Adapter, Mini USB Bluetooth 5.0 Transmitter Receiver Wireless 3.5mm Aux Jack Adapter Hands-Free Car K....	40953	5	public/uploads/images/ZQWINT_Bluetooth_Car_Adapter__Mini_USB_Bluetooth_5_0_Transmitter_Receiver_Wireless_3_5mm_Aux_Jack_Adapter_Hands_Free_Car_K___.jpg	2025-11-01 17:07:55.179175	2025-11-01 17:07:55.179175	\N
83	1	PROTECTRON 6.35X32mm GLASS FUSE/INVERTER FUSE - 1A (Pack of 10)	This is a generic description for PROTECTRON 6.35X32mm GLASS FUSE/INVERTER FUSE - 1A (Pack of 10).	7303	45	public/uploads/images/PROTECTRON_6_35X32mm_GLASS_FUSE_INVERTER_FUSE___1A__Pack_of_10_.jpg	2025-11-01 17:07:55.235274	2025-11-01 17:07:55.235274	\N
84	18	Cave Maruti Suzuki Male-Female Stereo Coupler Harness For All Suzuki Cars.	This is a generic description for Cave Maruti Suzuki Male-Female Stereo Coupler Harness For All Suzuki Cars..	108834	20	public/uploads/images/Cave_Maruti_Suzuki_Male_Female_Stereo_Coupler_Harness_For_All_Suzuki_Cars_.jpg	2025-11-01 17:07:55.288037	2025-11-01 17:07:55.288037	\N
85	16	COVERBLACK Rubber Back Cover for Infinix X6815B / Zero 5G 2021 - Transparent	This is a generic description for COVERBLACK Rubber Back Cover for Infinix X6815B / Zero 5G 2021 - Transparent.	27676	19	public/uploads/images/COVERBLACK_Rubber_Back_Cover_for_Infinix_X6815B___Zero_5G_2021___Transparent.jpg	2025-11-01 17:07:55.341051	2025-11-01 17:07:55.341051	\N
86	7	Die Hard Dual Purpose 360-Degree Rotating Mobile Car Mount Holder Stand for Windscreen, Dashboard & Table Desk with Double...	This is a generic description for Die Hard Dual Purpose 360-Degree Rotating Mobile Car Mount Holder Stand for Windscreen, Dashboard & Table Desk with Double....	62645	39	public/uploads/images/Die_Hard_Dual_Purpose_360_Degree_Rotating_Mobile_Car_Mount_Holder_Stand_for_Windscreen__Dashboard___Table_Desk_with_Double___.jpg	2025-11-01 17:07:55.392128	2025-11-01 17:07:55.392128	\N
87	20	ESPtronics 4.1 Amplifier Board 12v DC Home Theater Kit Board Amplifier Circuit with Bass Boost and Treble Support TDA2030 ...	This is a generic description for ESPtronics 4.1 Amplifier Board 12v DC Home Theater Kit Board Amplifier Circuit with Bass Boost and Treble Support TDA2030 ....	100980	8	public/uploads/images/ESPtronics_4_1_Amplifier_Board_12v_DC_Home_Theater_Kit_Board_Amplifier_Circuit_with_Bass_Boost_and_Treble_Support_TDA2030____.jpg	2025-11-01 17:07:55.445364	2025-11-01 17:07:55.445364	\N
88	22	WEON® Tiny Subwoofer Preamp kit with Volume Control for Tight Bass | Low Pass Filter | Bass Board | Inbuilt Gain | DC Sing...	This is a generic description for WEON® Tiny Subwoofer Preamp kit with Volume Control for Tight Bass | Low Pass Filter | Bass Board | Inbuilt Gain | DC Sing....	58531	30	public/uploads/images/WEON___Tiny_Subwoofer_Preamp_kit_with_Volume_Control_for_Tight_Bass___Low_Pass_Filter___Bass_Board___Inbuilt_Gain___DC_Sing___.jpg	2025-11-01 17:07:55.501101	2025-11-01 17:07:55.501101	\N
89	16	jiaruixin 6 Volt Kids Ride On Car Charger, 6V Battery Charger for Kid Trax Toddler Quad Hello Kitty SUV Battery Supply Pow...	This is a generic description for jiaruixin 6 Volt Kids Ride On Car Charger, 6V Battery Charger for Kid Trax Toddler Quad Hello Kitty SUV Battery Supply Pow....	110891	15	public/uploads/images/jiaruixin_6_Volt_Kids_Ride_On_Car_Charger__6V_Battery_Charger_for_Kid_Trax_Toddler_Quad_Hello_Kitty_SUV_Battery_Supply_Pow___.jpg	2025-11-01 17:07:55.557317	2025-11-01 17:07:55.557317	\N
90	27	Ceuta Retails Motorcycle Phone Holder with USB Charger 360 Rotation Bike Mobile Charger Fast Charging Bike Mobile Holder (...	This is a generic description for Ceuta Retails Motorcycle Phone Holder with USB Charger 360 Rotation Bike Mobile Charger Fast Charging Bike Mobile Holder (....	82280	34	public/uploads/images/Ceuta_Retails_Motorcycle_Phone_Holder_with_USB_Charger_360_Rotation_Bike_Mobile_Charger_Fast_Charging_Bike_Mobile_Holder_____.jpg	2025-11-01 17:07:55.608282	2025-11-01 17:07:55.608282	\N
91	25	DHRUV-PRO CA-188 Multifunction LED Inverter for Backlight, DC LED Controller Board Controller Board, 12 Connectors, LED St...	This is a generic description for DHRUV-PRO CA-188 Multifunction LED Inverter for Backlight, DC LED Controller Board Controller Board, 12 Connectors, LED St....	61336	15	public/uploads/images/DHRUV_PRO_CA_188_Multifunction_LED_Inverter_for_Backlight__DC_LED_Controller_Board_Controller_Board__12_Connectors__LED_St___.jpg	2025-11-01 17:07:55.662697	2025-11-01 17:07:55.662697	\N
92	24	xcluma M38 BLT 20M 4.2 5.0 MP3 Lossless Decoder Stereo Wireless Bluetooth Audio Receiver Board Module	This is a generic description for xcluma M38 BLT 20M 4.2 5.0 MP3 Lossless Decoder Stereo Wireless Bluetooth Audio Receiver Board Module.	65263	37	public/uploads/images/xcluma_M38_BLT_20M_4_2_5_0_MP3_Lossless_Decoder_Stereo_Wireless_Bluetooth_Audio_Receiver_Board_Module.jpg	2025-11-01 17:07:55.717222	2025-11-01 17:07:55.717222	\N
93	3	R.J.VON - Mount,Mobile Phone Mount Bar for RE Himalayan BS4 2017-2021 Model	This is a generic description for R.J.VON - Mount,Mobile Phone Mount Bar for RE Himalayan BS4 2017-2021 Model.	124168	12	public/uploads/images/R_J_VON___Mount_Mobile_Phone_Mount_Bar_for_RE_Himalayan_BS4_2017_2021_Model.jpg	2025-11-01 17:07:56.79766	2025-11-01 17:07:56.79766	\N
94	27	A2D Shark Fin Shape Decorative Roof Car Antenna Black For Tata Indigo Ecs	This is a generic description for A2D Shark Fin Shape Decorative Roof Car Antenna Black For Tata Indigo Ecs.	37213	37	public/uploads/images/A2D_Shark_Fin_Shape_Decorative_Roof_Car_Antenna_Black_For_Tata_Indigo_Ecs.jpg	2025-11-01 17:07:56.852026	2025-11-01 17:07:56.852026	\N
95	28	Bumble Rainguard PVC Speakers Adapters for 6-6.5" Car Speaker (Pair)	This is a generic description for Bumble Rainguard PVC Speakers Adapters for 6-6.5" Car Speaker (Pair).	55913	14	public/uploads/images/Bumble_Rainguard_PVC_Speakers_Adapters_for_6_6_5__Car_Speaker__Pair_.jpg	2025-11-01 17:07:56.90574	2025-11-01 17:07:56.90574	\N
96	21	Auto Pearl White Shark Fin Signal Receiver (AM/FM) Antenna Compatiable with - Verna Fluidic 4S	This is a generic description for Auto Pearl White Shark Fin Signal Receiver (AM/FM) Antenna Compatiable with - Verna Fluidic 4S.	93313	20	public/uploads/images/Auto_Pearl_White_Shark_Fin_Signal_Receiver__AM_FM__Antenna_Compatiable_with___Verna_Fluidic_4S.jpg	2025-11-01 17:07:56.964925	2025-11-01 17:07:56.964925	\N
97	28	BOCXN Universal Magnet Phone Car Mount Holder for Windshield/Dashboard | Portable Pocket Sized | Lightweight | Travel Stan...	This is a generic description for BOCXN Universal Magnet Phone Car Mount Holder for Windshield/Dashboard | Portable Pocket Sized | Lightweight | Travel Stan....	37213	34	public/uploads/images/BOCXN_Universal_Magnet_Phone_Car_Mount_Holder_for_Windshield_Dashboard___Portable_Pocket_Sized___Lightweight___Travel_Stan___.jpg	2025-11-01 17:07:57.026726	2025-11-01 17:07:57.026726	\N
98	23	JXL -T110 High Efficiency Dome Car Tweeter for Coaxial Car Speaker 360W MAX (Pair) Black	This is a generic description for JXL -T110 High Efficiency Dome Car Tweeter for Coaxial Car Speaker 360W MAX (Pair) Black.	130713	48	public/uploads/images/JXL__T110_High_Efficiency_Dome_Car_Tweeter_for_Coaxial_Car_Speaker_360W_MAX__Pair__Black.jpg	2025-11-01 17:07:57.084837	2025-11-01 17:07:57.084837	\N
99	12	SPYKART Car Rearview Mirror Phone Holder 360 Degree Extendable and Retractable, Universal 360° Car Rearview Mirror Mobile ...	This is a generic description for SPYKART Car Rearview Mirror Phone Holder 360 Degree Extendable and Retractable, Universal 360° Car Rearview Mirror Mobile ....	74613	19	public/uploads/images/SPYKART_Car_Rearview_Mirror_Phone_Holder_360_Degree_Extendable_and_Retractable__Universal_360___Car_Rearview_Mirror_Mobile____.jpg	2025-11-01 17:07:57.148397	2025-11-01 17:07:57.148397	\N
100	20	CAROMATIC® Replacement Antenna Rod (Light Quality) for Maruti Suzuki Swift with Two Types of Thread Screws	This is a generic description for CAROMATIC® Replacement Antenna Rod (Light Quality) for Maruti Suzuki Swift with Two Types of Thread Screws.	45815	38	public/uploads/images/CAROMATIC___Replacement_Antenna_Rod__Light_Quality__for_Maruti_Suzuki_Swift_with_Two_Types_of_Thread_Screws.jpg	2025-11-01 17:07:57.21249	2025-11-01 17:07:57.21249	\N
101	25	Sparx mens Sd9039g Sneakers	This is a generic description for Sparx mens Sd9039g Sneakers.	93313	28	public/uploads/images/Sparx_mens_Sd9039g_Sneakers.jpg	2025-11-01 17:07:57.267882	2025-11-01 17:07:57.267882	\N
102	11	Sparx Mens Sm-439 Sneaker	This is a generic description for Sparx Mens Sm-439 Sneaker.	111078	32	public/uploads/images/Sparx_Mens_Sm_439_Sneaker.jpg	2025-11-01 17:07:57.323466	2025-11-01 17:07:57.323466	\N
103	17	crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M8W10	This is a generic description for crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M8W10.	579700	5	public/uploads/images/crocs_Unisex_Adult_Slate_Grey_Lime_Punch_Bayaband_Clog_205089_0GX_M8W10.jpg	2025-11-01 17:07:57.379582	2025-11-01 17:07:57.379582	\N
104	5	crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M9W11	This is a generic description for crocs Unisex Adult Slate Grey/Lime Punch Bayaband Clog 205089-0GX M9W11.	444499	44	public/uploads/images/crocs_Unisex_Adult_Slate_Grey_Lime_Punch_Bayaband_Clog_205089_0GX_M9W11.jpg	2025-11-01 17:07:57.433724	2025-11-01 17:07:57.433724	\N
105	30	crocs unisex-adult Bayaband Clog NAVY/PEPPER Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-4CC)	This is a generic description for crocs unisex-adult Bayaband Clog NAVY/PEPPER Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-4CC).	326689	32	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_NAVY_PEPPER_Clog___9_UK_Men__10_UK_Women__M10W12___205089_4CC_.jpg	2025-11-01 17:07:57.486924	2025-11-01 17:07:57.486924	\N
106	2	crocs Bayaband Unisex-Adult SLATEGREY/LIMEPUNCH_N Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-0GX)	This is a generic description for crocs Bayaband Unisex-Adult SLATEGREY/LIMEPUNCH_N Clog - 9 UK Men/ 10 UK Women (M10W12) (205089-0GX).	424677	46	public/uploads/images/crocs_Bayaband_Unisex_Adult_SLATEGREY_LIMEPUNCH_N_Clog___9_UK_Men__10_UK_Women__M10W12___205089_0GX_.jpg	2025-11-01 17:07:57.539611	2025-11-01 17:07:57.539611	\N
107	22	crocs unisex-adult Bayaband Clog SLATE GREY/LIME PUNCH Clog - 6 UK Men/ 7 UK Women (M7W9) (205089-0GX)	This is a generic description for crocs unisex-adult Bayaband Clog SLATE GREY/LIME PUNCH Clog - 6 UK Men/ 7 UK Women (M7W9) (205089-0GX).	359414	15	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_SLATE_GREY_LIME_PUNCH_Clog___6_UK_Men__7_UK_Women__M7W9___205089_0GX_.jpg	2025-11-01 17:07:57.593374	2025-11-01 17:07:57.593374	\N
108	15	crocs unisex-adult Bayaband Clog	This is a generic description for crocs unisex-adult Bayaband Clog.	326689	11	public/uploads/images/crocs_unisex_adult_Bayaband_Clog.jpg	2025-11-01 17:07:57.646641	2025-11-01 17:07:57.646641	\N
109	18	BATA Mens Boss-Slick Formal Shoes, (8516051), Black	This is a generic description for BATA Mens Boss-Slick Formal Shoes, (8516051), Black.	110891	25	public/uploads/images/BATA_Mens_Boss_Slick_Formal_Shoes___8516051___Black.jpg	2025-11-01 17:07:57.700986	2025-11-01 17:07:57.700986	\N
110	28	crocs unisex-adult Bayaband Clog Clog	This is a generic description for crocs unisex-adult Bayaband Clog Clog.	326689	16	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_Clog.jpg	2025-11-01 17:07:57.755054	2025-11-01 17:07:57.755054	\N
111	5	Sparx Mens Sd0323g Sneakers	This is a generic description for Sparx Mens Sd0323g Sneakers.	117623	35	public/uploads/images/Sparx_Mens_Sd0323g_Sneakers.jpg	2025-11-01 17:07:57.809007	2025-11-01 17:07:57.809007	\N
112	24	Sparx Mens Sd0734g Sneaker	This is a generic description for Sparx Mens Sd0734g Sneaker.	126973	17	public/uploads/images/Sparx_Mens_Sd0734g_Sneaker.jpg	2025-11-01 17:07:57.864798	2025-11-01 17:07:57.864798	\N
113	18	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	This is a generic description for crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0).	392139	30	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-11-01 17:07:57.915752	2025-11-01 17:07:57.915752	\N
115	9	Hush Puppies Mens Aaron Slip on Sneaker	This is a generic description for Hush Puppies Mens Aaron Slip on Sneaker.	581383	10	public/uploads/images/Hush_Puppies_Mens_Aaron_Slip_on_Sneaker.jpg	2025-11-01 17:07:58.022033	2025-11-01 17:07:58.022033	\N
116	5	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	This is a generic description for crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0).	303127	30	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-11-01 17:07:58.074965	2025-11-01 17:07:58.074965	\N
117	5	Hush Puppies mens Robert Fisherman Fisherman Sandals	This is a generic description for Hush Puppies mens Robert Fisherman Fisherman Sandals.	4264	15	public/uploads/images/Hush_Puppies_mens_Robert_Fisherman_Fisherman_Sandals.jpg	2025-11-01 17:07:58.130977	2025-11-01 17:07:58.130977	\N
118	8	crocs mens Bayaband Clog Outdoor Sandals	This is a generic description for crocs mens Bayaband Clog Outdoor Sandals.	326689	31	public/uploads/images/crocs_mens_Bayaband_Clog_Outdoor_Sandals.jpg	2025-11-01 17:07:58.184907	2025-11-01 17:07:58.184907	\N
119	26	US Polo Association Men's Panal Sneakers	This is a generic description for US Polo Association Men's Panal Sneakers.	336413	33	public/uploads/images/US_Polo_Association_Men_s_Panal_Sneakers.jpg	2025-11-01 17:07:58.241329	2025-11-01 17:07:58.241329	\N
120	8	crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0)	This is a generic description for crocs unisex-adult Bayaband Clog LEMON/WHITE Clog - 8 UK Men/ 9 UK Women (M9W11) (205089-7B0).	339779	43	public/uploads/images/crocs_unisex_adult_Bayaband_Clog_LEMON_WHITE_Clog___8_UK_Men__9_UK_Women__M9W11___205089_7B0_.jpg	2025-11-01 17:07:58.295502	2025-11-01 17:07:58.295502	\N
121	21	Phenovo 35Pcs Double Sided Bra Stickers Tape One-off Body Clothing Bra Strip 10mm	This is a generic description for Phenovo 35Pcs Double Sided Bra Stickers Tape One-off Body Clothing Bra Strip 10mm.	36839	18	public/uploads/images/Phenovo_35Pcs_Double_Sided_Bra_Stickers_Tape_One_off_Body_Clothing_Bra_Strip_10mm.jpg	2025-11-01 17:08:00.186435	2025-11-01 17:08:00.186435	\N
122	13	Women Bra Extender 2 Hook Soft Elastic Bra Extension Extenders Pack of 3	This is a generic description for Women Bra Extender 2 Hook Soft Elastic Bra Extension Extenders Pack of 3.	37213	12	public/uploads/images/Women_Bra_Extender_2_Hook_Soft_Elastic_Bra_Extension_Extenders_Pack_of_3.jpg	2025-11-01 17:08:00.263559	2025-11-01 17:08:00.263559	\N
123	10	GoSriKi Women's Georgette Blend Printed Saree With Blouse Piece (MAHA-BLUE-GS_Blue_Free Size)	This is a generic description for GoSriKi Women's Georgette Blend Printed Saree With Blouse Piece (MAHA-BLUE-GS_Blue_Free Size).	54043	28	public/uploads/images/GoSriKi_Women_s_Georgette_Blend_Printed_Saree_With_Blouse_Piece__MAHA_BLUE_GS_Blue_Free_Size_.jpg	2025-11-01 17:08:00.350815	2025-11-01 17:08:00.350815	\N
124	8	Sun Fashion And Lifestyle Women's Cotton Print Unstitched Salwar Suit Material, 2 Mtr Printed Cotton Salwar, Stylish Chiff...	This is a generic description for Sun Fashion And Lifestyle Women's Cotton Print Unstitched Salwar Suit Material, 2 Mtr Printed Cotton Salwar, Stylish Chiff....	93313	30	public/uploads/images/Sun_Fashion_And_Lifestyle_Women_s_Cotton_Print_Unstitched_Salwar_Suit_Material__2_Mtr_Printed_Cotton_Salwar__Stylish_Chiff___.jpg	2025-11-01 17:08:00.426476	2025-11-01 17:08:00.426476	\N
125	10	GoSriKi Women's Cotton Blend Printed Kurta and Pant with Dupatta Set (KALEPING-Pista-Nw-GS)	This is a generic description for GoSriKi Women's Cotton Blend Printed Kurta and Pant with Dupatta Set (KALEPING-Pista-Nw-GS).	115566	39	public/uploads/images/GoSriKi_Women_s_Cotton_Blend_Printed_Kurta_and_Pant_with_Dupatta_Set__KALEPING_Pista_Nw_GS_.jpg	2025-11-01 17:08:00.50034	2025-11-01 17:08:00.50034	\N
126	2	Creature Black & Green Sunglasses Combo For Men & Women with UV Protection (Lens-Black & Green||Frame-Black||SUN-001-003)...	This is a generic description for Creature Black & Green Sunglasses Combo For Men & Women with UV Protection (Lens-Black & Green||Frame-Black||SUN-001-003)....	74613	25	public/uploads/images/Creature_Black___Green_Sunglasses_Combo_For_Men___Women_with_UV_Protection__Lens_Black___Green__Frame_Black__SUN_001_003____.jpg	2025-11-01 17:08:00.572957	2025-11-01 17:08:00.572957	\N
127	24	SKULLFIT Sports Headbands for Men (Black) - Lightweight Moisture Wicking Workout Sweatbands for Running, Gym, Yoga, Cyclin...	This is a generic description for SKULLFIT Sports Headbands for Men (Black) - Lightweight Moisture Wicking Workout Sweatbands for Running, Gym, Yoga, Cyclin....	55726	20	public/uploads/images/SKULLFIT_Sports_Headbands_for_Men__Black____Lightweight_Moisture_Wicking_Workout_Sweatbands_for_Running__Gym__Yoga__Cyclin___.jpg	2025-11-01 17:08:00.643407	2025-11-01 17:08:00.643407	\N
128	16	KeepCart Women Tummy Control Shapewear High Waist Trainer Thigh Slimmer	This is a generic description for KeepCart Women Tummy Control Shapewear High Waist Trainer Thigh Slimmer.	74239	27	public/uploads/images/KeepCart_Women_Tummy_Control_Shapewear_High_Waist_Trainer_Thigh_Slimmer.jpg	2025-11-01 17:08:00.718031	2025-11-01 17:08:00.718031	\N
129	10	SAJANI Boob Tape with 10 Nipple Pasties, multipurpose Body Tape for Women, Push Up & Lifting Breast Tape, Boob Tape for La...	This is a generic description for SAJANI Boob Tape with 10 Nipple Pasties, multipurpose Body Tape for Women, Push Up & Lifting Breast Tape, Boob Tape for La....	46376	17	public/uploads/images/SAJANI_Boob_Tape_with_10_Nipple_Pasties__multipurpose_Body_Tape_for_Women__Push_Up___Lifting_Breast_Tape__Boob_Tape_for_La___.jpg	2025-11-01 17:08:00.78946	2025-11-01 17:08:00.78946	\N
130	11	ANNI DESIGNER Women's Cotton Blend Printed Straight Kurta with Pant & Dupatta (Rapat)	This is a generic description for ANNI DESIGNER Women's Cotton Blend Printed Straight Kurta with Pant & Dupatta (Rapat).	89386	7	public/uploads/images/ANNI_DESIGNER_Women_s_Cotton_Blend_Printed_Straight_Kurta_with_Pant___Dupatta__Rapat_.jpg	2025-11-01 17:08:00.864094	2025-11-01 17:08:00.864094	\N
131	16	ELEGANTE Jewel-Detail Frames Square Oversized Sunglasses for Women	This is a generic description for ELEGANTE Jewel-Detail Frames Square Oversized Sunglasses for Women.	80597	8	public/uploads/images/ELEGANTE_Jewel_Detail_Frames_Square_Oversized_Sunglasses_for_Women.jpg	2025-11-01 17:08:00.974495	2025-11-01 17:08:00.974495	\N
132	1	XEMIT Fake Collar Cleavage Cover Under Garments for Women Airport Outfit for Women Clip on Camisole for Women deep Neck Co...	This is a generic description for XEMIT Fake Collar Cleavage Cover Under Garments for Women Airport Outfit for Women Clip on Camisole for Women deep Neck Co....	52173	38	public/uploads/images/XEMIT_Fake_Collar_Cleavage_Cover_Under_Garments_for_Women_Airport_Outfit_for_Women_Clip_on_Camisole_for_Women_deep_Neck_Co___.jpg	2025-11-01 17:08:01.101865	2025-11-01 17:08:01.101865	\N
133	3	Jalther Handicrafts Women's Ikat Hand Block Print Jaipuri Cotton Mulmul Saree with Blouse Piece	This is a generic description for Jalther Handicrafts Women's Ikat Hand Block Print Jaipuri Cotton Mulmul Saree with Blouse Piece.	147543	37	public/uploads/images/Jalther_Handicrafts_Women_s_Ikat_Hand_Block_Print_Jaipuri_Cotton_Mulmul_Saree_with_Blouse_Piece.jpg	2025-11-01 17:08:01.175941	2025-11-01 17:08:01.175941	\N
134	10	SIGHTBOMB WRAP Around Extended Sleeves Ribbed Tops for Women (Free Size)	This is a generic description for SIGHTBOMB WRAP Around Extended Sleeves Ribbed Tops for Women (Free Size).	72556	24	public/uploads/images/SIGHTBOMB_WRAP_Around_Extended_Sleeves_Ribbed_Tops_for_Women__Free_Size_.jpg	2025-11-01 17:08:01.244535	2025-11-01 17:08:01.244535	\N
135	9	Enamor Mid Waist Cotton Panty	This is a generic description for Enamor Mid Waist Cotton Panty.	4398	11	public/uploads/images/Enamor_Mid_Waist_Cotton_Panty.jpg	2025-11-01 17:08:01.315745	2025-11-01 17:08:01.315745	\N
136	1	Boldfit Tummy Shaper for Women & Men Sweat Slim Belt Tummy Belt Shapewear for Belly. Body Shaper Belt for Stomach Fitness ...	This is a generic description for Boldfit Tummy Shaper for Women & Men Sweat Slim Belt Tummy Belt Shapewear for Belly. Body Shaper Belt for Stomach Fitness ....	74613	8	public/uploads/images/Boldfit_Tummy_Shaper_for_Women___Men_Sweat_Slim_Belt_Tummy_Belt_Shapewear_for_Belly__Body_Shaper_Belt_for_Stomach_Fitness____.jpg	2025-11-01 17:08:01.385829	2025-11-01 17:08:01.385829	\N
137	28	GoSriKi Women's Woven Georgette Saree (BND-Multi GO_Multicolour)	This is a generic description for GoSriKi Women's Woven Georgette Saree (BND-Multi GO_Multicolour).	55913	40	public/uploads/images/GoSriKi_Women_s_Woven_Georgette_Saree__BND_Multi_GO_Multicolour_.jpg	2025-11-01 17:08:01.457351	2025-11-01 17:08:01.457351	\N
138	19	Ishin Poly Georgette Black Printed Women's Saree/Sari With Lace	This is a generic description for Ishin Poly Georgette Black Printed Women's Saree/Sari With Lace.	7746	12	public/uploads/images/Ishin_Poly_Georgette_Black_Printed_Women_s_Saree_Sari_With_Lace.jpg	2025-11-01 17:08:01.545766	2025-11-01 17:08:01.545766	\N
139	3	Bee M Pee Designer Womens sarees for women	This is a generic description for Bee M Pee Designer Womens sarees for women.	61336	33	public/uploads/images/Bee_M_Pee_Designer_Womens_sarees_for_women.jpg	2025-11-01 17:08:01.61886	2025-11-01 17:08:01.61886	\N
140	2	GoSriKi Women's Rayon Straight Printed Kurta with Pant & Dupatta (Bulgeriya-GO)	This is a generic description for GoSriKi Women's Rayon Straight Printed Kurta with Pant & Dupatta (Bulgeriya-GO).	126973	13	public/uploads/images/GoSriKi_Women_s_Rayon_Straight_Printed_Kurta_with_Pant___Dupatta__Bulgeriya_GO_.jpg	2025-11-01 17:08:01.688399	2025-11-01 17:08:01.688399	\N
141	27	Lloyd 1.5 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White, Gls18I3...	This is a generic description for Lloyd 1.5 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White, Gls18I3....	6170813	5	public/uploads/images/Lloyd_1_5_Ton_3_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White__Gls18I3___.jpg	2025-11-01 17:08:01.750633	2025-11-01 17:08:01.750633	\N
142	8	LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	This is a generic description for LG 1.5 Ton 5 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio....	8693630	16	public/uploads/images/LG_1_5_Ton_5_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-11-01 17:08:01.803354	2025-11-01 17:08:01.803354	\N
143	3	LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,...	This is a generic description for LG 1 Ton 4 Star Ai Dual Inverter Split Ac (Copper, Super Convertible 6-In-1 Cooling, Hd Filter With Anti Virus Protection,....	6449630	45	public/uploads/images/LG_1_Ton_4_Star_Ai_Dual_Inverter_Split_Ac__Copper__Super_Convertible_6_In_1_Cooling__Hd_Filter_With_Anti_Virus_Protection____.jpg	2025-11-01 17:08:01.856153	2025-11-01 17:08:01.856153	\N
144	24	LG 1.5 Ton 3 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio...	This is a generic description for LG 1.5 Ton 3 Star AI DUAL Inverter Split AC (Copper, Super Convertible 6-in-1 Cooling, HD Filter with Anti-Virus Protectio....	7104130	18	public/uploads/images/LG_1_5_Ton_3_Star_AI_DUAL_Inverter_Split_AC__Copper__Super_Convertible_6_in_1_Cooling__HD_Filter_with_Anti_Virus_Protectio___.jpg	2025-11-01 17:08:01.91271	2025-11-01 17:08:01.91271	\N
145	7	Carrier 1.5 Ton 3 Star Inverter Split AC (Copper,ESTER Dxi, 4-in-1 Flexicool Inverter, 2022 Model,R32,White)	This is a generic description for Carrier 1.5 Ton 3 Star Inverter Split AC (Copper,ESTER Dxi, 4-in-1 Flexicool Inverter, 2022 Model,R32,White).	6449630	5	public/uploads/images/Carrier_1_5_Ton_3_Star_Inverter_Split_AC__Copper_ESTER_Dxi__4_in_1_Flexicool_Inverter__2022_Model_R32_White_.jpg	2025-11-01 17:08:01.967965	2025-11-01 17:08:01.967965	\N
146	3	Voltas 1.4 Ton 3 Star Inverter Split AC(Copper, Adjustable Cooling, Anti-dust Filter, 2023 Model, 173V Vectra Platina, White)	This is a generic description for Voltas 1.4 Ton 3 Star Inverter Split AC(Copper, Adjustable Cooling, Anti-dust Filter, 2023 Model, 173V Vectra Platina, White).	5982130	31	public/uploads/images/Voltas_1_4_Ton_3_Star_Inverter_Split_AC_Copper__Adjustable_Cooling__Anti_dust_Filter__2023_Model__173V_Vectra_Platina__White_.jpg	2025-11-01 17:08:02.025226	2025-11-01 17:08:02.025226	\N
147	27	Lloyd 1.0 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	This is a generic description for Lloyd 1.0 Ton 3 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr....	5609813	25	public/uploads/images/Lloyd_1_0_Ton_3_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-11-01 17:08:02.094856	2025-11-01 17:08:02.094856	\N
148	19	Lloyd 1.5 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	This is a generic description for Lloyd 1.5 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr....	7478130	24	public/uploads/images/Lloyd_1_5_Ton_5_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-11-01 17:08:02.148948	2025-11-01 17:08:02.148948	\N
149	15	Carrier 1 Ton 3 Star AI Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling,Dual Filtration with HD & PM 2.5 F...	This is a generic description for Carrier 1 Ton 3 Star AI Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling,Dual Filtration with HD & PM 2.5 F....	5795130	11	public/uploads/images/Carrier_1_Ton_3_Star_AI_Flexicool_Inverter_Split_AC__Copper__Convertible_4_in_1_Cooling_Dual_Filtration_with_HD___PM_2_5_F___.jpg	2025-11-01 17:08:02.19984	2025-11-01 17:08:02.19984	\N
150	19	Voltas 1.5 Ton, 5 Star, Inverter Split AC(Copper, 4-in-1 Adjustable Mode, Anti-dust Filter, 2023 Model, 185V DAZJ, White)	This is a generic description for Voltas 1.5 Ton, 5 Star, Inverter Split AC(Copper, 4-in-1 Adjustable Mode, Anti-dust Filter, 2023 Model, 185V DAZJ, White).	7105813	38	public/uploads/images/Voltas_1_5_Ton__5_Star__Inverter_Split_AC_Copper__4_in_1_Adjustable_Mode__Anti_dust_Filter__2023_Model__185V_DAZJ__White_.jpg	2025-11-01 17:08:02.250634	2025-11-01 17:08:02.250634	\N
151	12	Daikin 1 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, 2023 M...	This is a generic description for Daikin 1 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, 2023 M....	6169130	25	public/uploads/images/Daikin_1_Ton_3_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__Triple_Display__Dew_Clean_Technology__Coanda_Airflow__2023_M___.jpg	2025-11-01 17:08:02.301474	2025-11-01 17:08:02.301474	\N
188	25	UPAKARMA Ayurveda Pure and Natural Shilajit/Shilajeet Resin 15g - Pack of 1	This is a generic description for UPAKARMA Ayurveda Pure and Natural Shilajit/Shilajeet Resin 15g - Pack of 1.	168113	27	public/uploads/images/UPAKARMA_Ayurveda_Pure_and_Natural_Shilajit_Shilajeet_Resin_15g___Pack_of_1.jpg	2025-11-01 17:08:08.991444	2025-11-01 17:08:08.991444	\N
152	8	Daikin 1.5 Ton 5 Star Inverter Split AC (Copper, PM 2.5 Filter, 2022 Model, MTKM50U, White)	This is a generic description for Daikin 1.5 Ton 5 Star Inverter Split AC (Copper, PM 2.5 Filter, 2022 Model, MTKM50U, White).	8413130	34	public/uploads/images/Daikin_1_5_Ton_5_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__2022_Model__MTKM50U__White_.jpg	2025-11-01 17:08:02.351865	2025-11-01 17:08:02.351865	\N
153	2	Panasonic 1.5 Ton 5 Star Wi-Fi Inverter Smart Split AC (Copper Condenser, 7 in 1 Convertible with additional AI Mode, 4 Wa...	This is a generic description for Panasonic 1.5 Ton 5 Star Wi-Fi Inverter Smart Split AC (Copper Condenser, 7 in 1 Convertible with additional AI Mode, 4 Wa....	8600130	25	public/uploads/images/Panasonic_1_5_Ton_5_Star_Wi_Fi_Inverter_Smart_Split_AC__Copper_Condenser__7_in_1_Convertible_with_additional_AI_Mode__4_Wa___.jpg	2025-11-01 17:08:02.402342	2025-11-01 17:08:02.402342	\N
154	9	Carrier 1.5 Ton 5 Star AI Flexicool Inverter Split AC (Copper, Convertible 6-in-1 Cooling,Dual Filtration with HD & PM 2.5...	This is a generic description for Carrier 1.5 Ton 5 Star AI Flexicool Inverter Split AC (Copper, Convertible 6-in-1 Cooling,Dual Filtration with HD & PM 2.5....	7853813	13	public/uploads/images/Carrier_1_5_Ton_5_Star_AI_Flexicool_Inverter_Split_AC__Copper__Convertible_6_in_1_Cooling_Dual_Filtration_with_HD___PM_2_5___.jpg	2025-11-01 17:08:02.45895	2025-11-01 17:08:02.45895	\N
155	22	Whirlpool 1.5 Ton 3 Star, Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling Mode, HD Filter 2023 Model, S3K1...	This is a generic description for Whirlpool 1.5 Ton 3 Star, Flexicool Inverter Split AC (Copper, Convertible 4-in-1 Cooling Mode, HD Filter 2023 Model, S3K1....	5982130	31	public/uploads/images/Whirlpool_1_5_Ton_3_Star__Flexicool_Inverter_Split_AC__Copper__Convertible_4_in_1_Cooling_Mode__HD_Filter_2023_Model__S3K1___.jpg	2025-11-01 17:08:02.515351	2025-11-01 17:08:02.515351	\N
156	9	Samsung 1.5 Ton 3 Star Inverter Split AC (Copper, Convertible 5-in-1 Cooling Mode, Easy Filter Plus (Anti-Bacteria), 2023 ...	This is a generic description for Samsung 1.5 Ton 3 Star Inverter Split AC (Copper, Convertible 5-in-1 Cooling Mode, Easy Filter Plus (Anti-Bacteria), 2023 ....	6638313	23	public/uploads/images/Samsung_1_5_Ton_3_Star_Inverter_Split_AC__Copper__Convertible_5_in_1_Cooling_Mode__Easy_Filter_Plus__Anti_Bacteria___2023____.jpg	2025-11-01 17:08:02.574997	2025-11-01 17:08:02.574997	\N
157	17	Lloyd 1.0 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr...	This is a generic description for Lloyd 1.0 Ton 5 Star Inverter Split Ac (5 In 1 Convertible, Copper, Anti-Viral + Pm 2.5 Filter, 2023 Model, White With Chr....	6358000	5	public/uploads/images/Lloyd_1_0_Ton_5_Star_Inverter_Split_Ac__5_In_1_Convertible__Copper__Anti_Viral___Pm_2_5_Filter__2023_Model__White_With_Chr___.jpg	2025-11-01 17:08:02.629299	2025-11-01 17:08:02.629299	\N
158	6	Godrej 1.5 Ton 5 Star 5-In-1 Convertible, Inverter Split AC (100% Copper, Heavy Duty Cooling at 52°C, 2023 Model,AC 1.5T E...	This is a generic description for Godrej 1.5 Ton 5 Star 5-In-1 Convertible, Inverter Split AC (100% Copper, Heavy Duty Cooling at 52°C, 2023 Model,AC 1.5T E....	7010630	50	public/uploads/images/Godrej_1_5_Ton_5_Star_5_In_1_Convertible__Inverter_Split_AC__100__Copper__Heavy_Duty_Cooling_at_52__C__2023_Model_AC_1_5T_E___.jpg	2025-11-01 17:08:02.680743	2025-11-01 17:08:02.680743	\N
159	15	Godrej 1 Ton 3 Star Inverter Split Ac Model 2023 (100% Copper,5-In-1 Convertible, Ac 1T Ei 12Tinv3R32-Gwa Split, White)	This is a generic description for Godrej 1 Ton 3 Star Inverter Split Ac Model 2023 (100% Copper,5-In-1 Convertible, Ac 1T Ei 12Tinv3R32-Gwa Split, White).	5514630	40	public/uploads/images/Godrej_1_Ton_3_Star_Inverter_Split_Ac_Model_2023__100__Copper_5_In_1_Convertible__Ac_1T_Ei_12Tinv3R32_Gwa_Split__White_.jpg	2025-11-01 17:08:02.733588	2025-11-01 17:08:02.733588	\N
160	2	Daikin 1.5 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, MTKL...	This is a generic description for Daikin 1.5 Ton 3 Star Inverter Split AC (Copper, PM 2.5 Filter, Triple Display, Dew Clean Technology, Coanda Airflow, MTKL....	7386313	40	public/uploads/images/Daikin_1_5_Ton_3_Star_Inverter_Split_AC__Copper__PM_2_5_Filter__Triple_Display__Dew_Clean_Technology__Coanda_Airflow__MTKL___.jpg	2025-11-01 17:08:02.784959	2025-11-01 17:08:02.784959	\N
161	22	NIVIA Encounter Stockings-Large	This is a generic description for NIVIA Encounter Stockings-Large.	6857	31	public/uploads/images/NIVIA_Encounter_Stockings_Large.jpg	2025-11-01 17:08:07.078763	2025-11-01 17:08:07.078763	\N
162	3	Amazon Brand - Symactive Sprinter S2000 Series, 26T Geared Mountain Bike (Shimano 21-Speed Gear), Front Suspension, Dual D...	This is a generic description for Amazon Brand - Symactive Sprinter S2000 Series, 26T Geared Mountain Bike (Shimano 21-Speed Gear), Front Suspension, Dual D....	1551913	17	public/uploads/images/Amazon_Brand___Symactive_Sprinter_S2000_Series__26T_Geared_Mountain_Bike__Shimano_21_Speed_Gear___Front_Suspension__Dual_D___.jpg	2025-11-01 17:08:07.156444	2025-11-01 17:08:07.156444	\N
163	14	Leader Kids Children, Boys, Girls 20T Road Bike , 20 Inches Steel Frame , Single Speed Cycle for 7-10 Years , Sea Green & ...	This is a generic description for Leader Kids Children, Boys, Girls 20T Road Bike , 20 Inches Steel Frame , Single Speed Cycle for 7-10 Years , Sea Green & ....	747813	37	public/uploads/images/Leader_Kids_Children__Boys__Girls_20T_Road_Bike___20_Inches_Steel_Frame___Single_Speed_Cycle_for_7_10_Years___Sea_Green______.jpg	2025-11-01 17:08:07.228939	2025-11-01 17:08:07.228939	\N
164	12	AmazonBasics Multipurpose Cycle Tool Kit with Bottle Holder	This is a generic description for AmazonBasics Multipurpose Cycle Tool Kit with Bottle Holder.	70312	6	public/uploads/images/AmazonBasics_Multipurpose_Cycle_Tool_Kit_with_Bottle_Holder.jpg	2025-11-01 17:08:07.305262	2025-11-01 17:08:07.305262	\N
165	9	N2S NEXT2SKIN Women's Low Ankle Length Sneaker Cotton Thumb Socks (Pack of 3) (Assorted)	This is a generic description for N2S NEXT2SKIN Women's Low Ankle Length Sneaker Cotton Thumb Socks (Pack of 3) (Assorted).	58531	15	public/uploads/images/N2S_NEXT2SKIN_Women_s_Low_Ankle_Length_Sneaker_Cotton_Thumb_Socks__Pack_of_3___Assorted_.jpg	2025-11-01 17:08:07.375526	2025-11-01 17:08:07.375526	\N
166	14	JoyRide Stylish Sports Plus Trike Push & Plug Baby Trike| Tricycle with Dual Storage Basket for Kids| Boys| Girls Age Grou...	This is a generic description for JoyRide Stylish Sports Plus Trike Push & Plug Baby Trike| Tricycle with Dual Storage Basket for Kids| Boys| Girls Age Grou....	308924	9	public/uploads/images/JoyRide_Stylish_Sports_Plus_Trike_Push___Plug_Baby_Trike__Tricycle_with_Dual_Storage_Basket_for_Kids__Boys__Girls_Age_Grou___.jpg	2025-11-01 17:08:07.44656	2025-11-01 17:08:07.44656	\N
167	28	UZARUS Womens Dry Fit Workout Top Sports Gym T-Shirt	This is a generic description for UZARUS Womens Dry Fit Workout Top Sports Gym T-Shirt.	65263	48	public/uploads/images/UZARUS_Womens_Dry_Fit_Workout_Top_Sports_Gym_T_Shirt.jpg	2025-11-01 17:08:07.518179	2025-11-01 17:08:07.518179	\N
168	16	Leader Spyder 27.5T MTB Cycle/Bike Single Speed with Complete Accessories for Men - Matt Black/Orange Ideal for 15+ Years...	This is a generic description for Leader Spyder 27.5T MTB Cycle/Bike Single Speed with Complete Accessories for Men - Matt Black/Orange Ideal for 15+ Years....	934813	7	public/uploads/images/Leader_Spyder_27_5T_MTB_Cycle_Bike_Single_Speed_with_Complete_Accessories_for_Men___Matt_Black_Orange_Ideal_for_15__Years___.jpg	2025-11-01 17:08:07.593317	2025-11-01 17:08:07.593317	\N
169	25	Proberos® Hi-Tech Performance Athletic Socks for Men Women, Rubber Anti-Slip and Thicken Cushion Sport Socks Ankle Length ...	This is a generic description for Proberos® Hi-Tech Performance Athletic Socks for Men Women, Rubber Anti-Slip and Thicken Cushion Sport Socks Ankle Length ....	73865	7	public/uploads/images/Proberos___Hi_Tech_Performance_Athletic_Socks_for_Men_Women__Rubber_Anti_Slip_and_Thicken_Cushion_Sport_Socks_Ankle_Length____.jpg	2025-11-01 17:08:07.670253	2025-11-01 17:08:07.670253	\N
170	13	Lifelong Conqueror Freeride Shimano Gear Cycle,27.5T Steel MTB Unisex Cycle with 21 Speed|Dual Disc Brake|Frame Size: 18"|...	This is a generic description for Lifelong Conqueror Freeride Shimano Gear Cycle,27.5T Steel MTB Unisex Cycle with 21 Speed|Dual Disc Brake|Frame Size: 18"|....	1963313	12	public/uploads/images/Lifelong_Conqueror_Freeride_Shimano_Gear_Cycle_27_5T_Steel_MTB_Unisex_Cycle_with_21_Speed_Dual_Disc_Brake_Frame_Size__18_____.jpg	2025-11-01 17:08:07.74641	2025-11-01 17:08:07.74641	\N
171	23	R for Rabbit Tiny Toes T10 Ace with EVA Wheels Kids/Baby Tricycle, Cycle for Kids, Tricycle for Kids for 1.5 to 5 Years Ba...	This is a generic description for R for Rabbit Tiny Toes T10 Ace with EVA Wheels Kids/Baby Tricycle, Cycle for Kids, Tricycle for Kids for 1.5 to 5 Years Ba....	349503	28	public/uploads/images/R_for_Rabbit_Tiny_Toes_T10_Ace_with_EVA_Wheels_Kids_Baby_Tricycle__Cycle_for_Kids__Tricycle_for_Kids_for_1_5_to_5_Years_Ba___.jpg	2025-11-01 17:08:07.822739	2025-11-01 17:08:07.822739	\N
172	7	MICHELIN 12206 Analogue Double Barrel Foot Pump with Rubber Feet (Black)	This is a generic description for MICHELIN 12206 Analogue Double Barrel Foot Pump with Rubber Feet (Black).	391765	25	public/uploads/images/MICHELIN_12206_Analogue_Double_Barrel_Foot_Pump_with_Rubber_Feet__Black_.jpg	2025-11-01 17:08:07.895467	2025-11-01 17:08:07.895467	\N
173	11	Nivia Plain Encounter Stockings (M, Blue) - Polyester Blend, Unisex, Knee Length, Pack of 1 Pair	This is a generic description for Nivia Plain Encounter Stockings (M, Blue) - Polyester Blend, Unisex, Knee Length, Pack of 1 Pair.	5544	9	public/uploads/images/Nivia_Plain_Encounter_Stockings__M__Blue____Polyester_Blend__Unisex__Knee_Length__Pack_of_1_Pair.jpg	2025-11-01 17:08:07.966241	2025-11-01 17:08:07.966241	\N
174	3	Enamor Women's Shorts (Black)	This is a generic description for Enamor Women's Shorts (Black).	53108	36	public/uploads/images/Enamor_Women_s_Shorts__Black_.jpg	2025-11-01 17:08:08.04079	2025-11-01 17:08:08.04079	\N
175	6	Lifelong Adjustable Cycling Helmet with Detachable Visor|Adjustable Light Weight Mountain Bike Cycle Helmet with Padding f...	This is a generic description for Lifelong Adjustable Cycling Helmet with Detachable Visor|Adjustable Light Weight Mountain Bike Cycle Helmet with Padding f....	149413	12	public/uploads/images/Lifelong_Adjustable_Cycling_Helmet_with_Detachable_Visor_Adjustable_Light_Weight_Mountain_Bike_Cycle_Helmet_with_Padding_f___.jpg	2025-11-01 17:08:08.109263	2025-11-01 17:08:08.109263	\N
176	24	RKPM Multi-Purpose Mountain Bike Bicycle Repair Tool Kit Allen Key Spoke Wrench 16 IN 1	This is a generic description for RKPM Multi-Purpose Mountain Bike Bicycle Repair Tool Kit Allen Key Spoke Wrench 16 IN 1.	36465	12	public/uploads/images/RKPM_Multi_Purpose_Mountain_Bike_Bicycle_Repair_Tool_Kit_Allen_Key_Spoke_Wrench_16_IN_1.jpg	2025-11-01 17:08:08.187639	2025-11-01 17:08:08.187639	\N
177	24	FUNEX Moisture Wicking and Non-Slip Exercise Workout Cotton Headband for Men and Women (Color Black & Blue | Pack of 2)	This is a generic description for FUNEX Moisture Wicking and Non-Slip Exercise Workout Cotton Headband for Men and Women (Color Black & Blue | Pack of 2).	36465	29	public/uploads/images/FUNEX_Moisture_Wicking_and_Non_Slip_Exercise_Workout_Cotton_Headband_for_Men_and_Women__Color_Black___Blue___Pack_of_2_.jpg	2025-11-01 17:08:08.260253	2025-11-01 17:08:08.260253	\N
178	7	Amazon Brand - Symactive Water Resistant Polyester Cycle Body Cover, Black	This is a generic description for Amazon Brand - Symactive Water Resistant Polyester Cycle Body Cover, Black.	67133	20	public/uploads/images/Amazon_Brand___Symactive_Water_Resistant_Polyester_Cycle_Body_Cover__Black.jpg	2025-11-01 17:08:08.333331	2025-11-01 17:08:08.333331	\N
179	24	AFPIN Cycle 15 in 1 Cycle Tool kit Multi-Purpose Wrench Mountain Cycle Repair Tool kit Allen Key Spoke Cycle Tool kit Set ...	This is a generic description for AFPIN Cycle 15 in 1 Cycle Tool kit Multi-Purpose Wrench Mountain Cycle Repair Tool kit Allen Key Spoke Cycle Tool kit Set ....	35343	35	public/uploads/images/AFPIN_Cycle_15_in_1_Cycle_Tool_kit_Multi_Purpose_Wrench_Mountain_Cycle_Repair_Tool_kit_Allen_Key_Spoke_Cycle_Tool_kit_Set____.jpg	2025-11-01 17:08:08.411411	2025-11-01 17:08:08.411411	\N
180	20	Jockey Women's Tailored Fit Thermal Top	This is a generic description for Jockey Women's Tailored Fit Thermal Top.	7565	7	public/uploads/images/Jockey_Women_s_Tailored_Fit_Thermal_Top.jpg	2025-11-01 17:08:08.505844	2025-11-01 17:08:08.505844	\N
181	28	MuscleBlaze Beginner's Whey Protein (Chocolate, 1 kg / 2.2 lb) No Added Sugar, Faster Muscle Recovery & Improved Strength	This is a generic description for MuscleBlaze Beginner's Whey Protein (Chocolate, 1 kg / 2.2 lb) No Added Sugar, Faster Muscle Recovery & Improved Strength.	252263	29	public/uploads/images/MuscleBlaze_Beginner_s_Whey_Protein__Chocolate__1_kg___2_2_lb__No_Added_Sugar__Faster_Muscle_Recovery___Improved_Strength.jpg	2025-11-01 17:08:08.563594	2025-11-01 17:08:08.563594	\N
182	8	Endura Mass Weight Gainer - 500 g (Chocolate)	This is a generic description for Endura Mass Weight Gainer - 500 g (Chocolate).	105281	22	public/uploads/images/Endura_Mass_Weight_Gainer___500_g__Chocolate_.jpg	2025-11-01 17:08:08.618583	2025-11-01 17:08:08.618583	\N
183	8	Neuherbs Skin Collagen, 210g | Collagen Supplement for Women and Men with Biotin, Vitamin C, E, Antioxidant blend ,For Glo...	This is a generic description for Neuherbs Skin Collagen, 210g | Collagen Supplement for Women and Men with Biotin, Vitamin C, E, Antioxidant blend ,For Glo....	140063	34	public/uploads/images/Neuherbs_Skin_Collagen__210g___Collagen_Supplement_for_Women_and_Men_with_Biotin__Vitamin_C__E__Antioxidant_blend__For_Glo___.jpg	2025-11-01 17:08:08.672771	2025-11-01 17:08:08.672771	\N
184	11	Carbamide Forte Melatonin Gummies 10mg for Better Sleep | Sleep Supplement - 60 Veg Gummies	This is a generic description for Carbamide Forte Melatonin Gummies 10mg for Better Sleep | Sleep Supplement - 60 Veg Gummies.	93313	12	public/uploads/images/Carbamide_Forte_Melatonin_Gummies_10mg_for_Better_Sleep___Sleep_Supplement___60_Veg_Gummies.jpg	2025-11-01 17:08:08.726798	2025-11-01 17:08:08.726798	\N
185	21	Carbamide Forte Multivitamin (100 Veg Tablets) for Women with 43 Ingredients	This is a generic description for Carbamide Forte Multivitamin (100 Veg Tablets) for Women with 43 Ingredients.	93313	27	public/uploads/images/Carbamide_Forte_Multivitamin__100_Veg_Tablets__for_Women_with_43_Ingredients.jpg	2025-11-01 17:08:08.82241	2025-11-01 17:08:08.82241	\N
186	17	Follihair New Nutraceutical Pack of 30N Tablets Bottle	This is a generic description for Follihair New Nutraceutical Pack of 30N Tablets Bottle.	106029	13	public/uploads/images/Follihair_New_Nutraceutical_Pack_of_30N_Tablets_Bottle.jpg	2025-11-01 17:08:08.877269	2025-11-01 17:08:08.877269	\N
187	5	Fast&Up Creatine Monohydrate (Pack of 250 gms Powder, 83 Servings, Unflavored), Helps Sustain Longer Workout, Muscle Repai...	This is a generic description for Fast&Up Creatine Monohydrate (Pack of 250 gms Powder, 83 Servings, Unflavored), Helps Sustain Longer Workout, Muscle Repai....	201025	24	public/uploads/images/Fast_Up_Creatine_Monohydrate__Pack_of_250_gms_Powder__83_Servings__Unflavored___Helps_Sustain_Longer_Workout__Muscle_Repai___.jpg	2025-11-01 17:08:08.936792	2025-11-01 17:08:08.936792	\N
189	19	Kapiva Dia Free Juice -(2L) | For Holistic Diabetes Care | Amla, Karela, Jamun, Guduchi & 7 More - Super Saver Pack of 2	This is a generic description for Kapiva Dia Free Juice -(2L) | For Holistic Diabetes Care | Amla, Karela, Jamun, Guduchi & 7 More - Super Saver Pack of 2.	184756	14	public/uploads/images/Kapiva_Dia_Free_Juice___2L____For_Holistic_Diabetes_Care___Amla__Karela__Jamun__Guduchi___7_More___Super_Saver_Pack_of_2.jpg	2025-11-01 17:08:09.050324	2025-11-01 17:08:09.050324	\N
190	23	Baidyanath Vansaar Triphala Juice, 1l | Helps Weight Management | Constipation Relief | 100% Herbal Juice made with organi...	This is a generic description for Baidyanath Vansaar Triphala Juice, 1l | Helps Weight Management | Constipation Relief | 100% Herbal Juice made with organi....	43571	32	public/uploads/images/Baidyanath_Vansaar_Triphala_Juice__1l___Helps_Weight_Management___Constipation_Relief___100__Herbal_Juice_made_with_organi___.jpg	2025-11-01 17:08:09.1053	2025-11-01 17:08:09.1053	\N
191	19	HERBALIFE Weight Loss Combo (Formula 1 Kulfi Flavor, shake mate, protein powder & Afresh Energy Drink Lemon Flavor (1250 GM)	This is a generic description for HERBALIFE Weight Loss Combo (Formula 1 Kulfi Flavor, shake mate, protein powder & Afresh Energy Drink Lemon Flavor (1250 GM).	568293	5	public/uploads/images/HERBALIFE_Weight_Loss_Combo__Formula_1_Kulfi_Flavor__shake_mate__protein_powder___Afresh_Energy_Drink_Lemon_Flavor__1250_GM_.jpg	2025-11-01 17:08:09.157956	2025-11-01 17:08:09.157956	\N
192	29	Cadbury Bournvita Chocolate Health Drink 1.5KG container (2 x 750g)	This is a generic description for Cadbury Bournvita Chocolate Health Drink 1.5KG container (2 x 750g).	110330	31	public/uploads/images/Cadbury_Bournvita_Chocolate_Health_Drink_1_5KG_container__2_x_750g_.jpg	2025-11-01 17:08:09.211545	2025-11-01 17:08:09.211545	\N
193	19	Trivang by Vedrisi Pure Original Himalayan Shilajit/Shilajeet Resin 100% Natural Resin 20G Pack	This is a generic description for Trivang by Vedrisi Pure Original Himalayan Shilajit/Shilajeet Resin 100% Natural Resin 20G Pack.	74613	27	public/uploads/images/Trivang_by_Vedrisi_Pure_Original_Himalayan_Shilajit_Shilajeet_Resin_100__Natural_Resin_20G_Pack.jpg	2025-11-01 17:08:09.266037	2025-11-01 17:08:09.266037	\N
194	9	Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg powder (Vanilla) - Box, Blue	This is a generic description for Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg powder (Vanilla) - Box, Blue.	5125	7	public/uploads/images/Pediasure_Complete_Balanced_Nutritional_Supplement_to_Help_Kids_Grow___Pack_of_2_kg_powder__Vanilla____Box__Blue.jpg	2025-11-01 17:08:09.320918	2025-11-01 17:08:09.320918	\N
195	12	herbalife F 1 Mango F 3 Protein Powder And Afresh Lemon	This is a generic description for herbalife F 1 Mango F 3 Protein Powder And Afresh Lemon.	462825	32	public/uploads/images/herbalife_F_1_Mango_F_3_Protein_Powder_And_Afresh_Lemon.jpg	2025-11-01 17:08:09.372936	2025-11-01 17:08:09.372936	\N
196	18	Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg Powder(Chocolate) Box, Purple	This is a generic description for Pediasure Complete Balanced Nutritional Supplement to Help Kids Grow - Pack of 2 kg Powder(Chocolate) Box, Purple.	504900	29	public/uploads/images/Pediasure_Complete_Balanced_Nutritional_Supplement_to_Help_Kids_Grow___Pack_of_2_kg_Powder_Chocolate__Box__Purple.jpg	2025-11-01 17:08:09.433239	2025-11-01 17:08:09.433239	\N
197	18	MuscleBlaze Omega 3 Fish Oil Gold 1250mg, 60 Omega 3 Fish Oil Capsules, Triple Strength Formula (560mg EPA & 400mg DHA)	This is a generic description for MuscleBlaze Omega 3 Fish Oil Gold 1250mg, 60 Omega 3 Fish Oil Capsules, Triple Strength Formula (560mg EPA & 400mg DHA).	158763	49	public/uploads/images/MuscleBlaze_Omega_3_Fish_Oil_Gold_1250mg__60_Omega_3_Fish_Oil_Capsules__Triple_Strength_Formula__560mg_EPA___400mg_DHA_.jpg	2025-11-01 17:08:09.502384	2025-11-01 17:08:09.502384	\N
198	20	Pediasure Zero Sucrose Complete Balanced Nutrition to Help Kids Grow - 400 gm Vanilla, Purple, (Pediasure Zero Sugar)	This is a generic description for Pediasure Zero Sucrose Complete Balanced Nutrition to Help Kids Grow - 400 gm Vanilla, Purple, (Pediasure Zero Sugar).	105655	6	public/uploads/images/Pediasure_Zero_Sucrose_Complete_Balanced_Nutrition_to_Help_Kids_Grow___400_gm_Vanilla__Purple___Pediasure_Zero_Sugar_.jpg	2025-11-01 17:08:09.562169	2025-11-01 17:08:09.562169	\N
199	5	Himalayan Organics Plant Based Vitamin B-12 | Natural Wheat Grass, Moringa, Alfalfa | Boost Energy Level | Good For Nervou...	This is a generic description for Himalayan Organics Plant Based Vitamin B-12 | Natural Wheat Grass, Moringa, Alfalfa | Boost Energy Level | Good For Nervou....	102663	40	public/uploads/images/Himalayan_Organics_Plant_Based_Vitamin_B_12___Natural_Wheat_Grass__Moringa__Alfalfa___Boost_Energy_Level___Good_For_Nervou___.jpg	2025-11-01 17:08:09.614375	2025-11-01 17:08:09.614375	\N
200	15	NAKPRO Perform Whey Protein Concentrate | 23g Protein, 5.05g BCAA per Serving | Muscle Recovery Workout Drink, Lean Muscle...	This is a generic description for NAKPRO Perform Whey Protein Concentrate | 23g Protein, 5.05g BCAA per Serving | Muscle Recovery Workout Drink, Lean Muscle....	257499	30	public/uploads/images/NAKPRO_Perform_Whey_Protein_Concentrate___23g_Protein__5_05g_BCAA_per_Serving___Muscle_Recovery_Workout_Drink__Lean_Muscle___.jpg	2025-11-01 17:08:09.667515	2025-11-01 17:08:09.667515	\N
201	9	Dog Shampoo & Puppy Shampoo - Naturally Organic Dog Shampoo for Smelly Dogs Grooming Products for Dogs, Deshedding Shampoo...	This is a generic description for Dog Shampoo & Puppy Shampoo - Naturally Organic Dog Shampoo for Smelly Dogs Grooming Products for Dogs, Deshedding Shampoo....	35343	39	public/uploads/images/Dog_Shampoo___Puppy_Shampoo___Naturally_Organic_Dog_Shampoo_for_Smelly_Dogs_Grooming_Products_for_Dogs__Deshedding_Shampoo___.jpg	2025-11-01 17:08:09.731752	2025-11-01 17:08:09.731752	\N
202	17	QIQI® Dog Bath Brush Body Scrubber Shampoo Dispenser Tick Remover for Shower Bathing and Shedding Soft Silicone Bristles B...	This is a generic description for QIQI® Dog Bath Brush Body Scrubber Shampoo Dispenser Tick Remover for Shower Bathing and Shedding Soft Silicone Bristles B....	37213	45	public/uploads/images/QIQI___Dog_Bath_Brush_Body_Scrubber_Shampoo_Dispenser_Tick_Remover_for_Shower_Bathing_and_Shedding_Soft_Silicone_Bristles_B___.jpg	2025-11-01 17:08:09.785214	2025-11-01 17:08:09.785214	\N
203	2	Foodie Puppies Anti-Bacterial Pet Wet Wipes for Dogs, Puppies, & Pets with Fresh Apple Scent 6"x 8" - Pack of 100 Wipes |(...	This is a generic description for Foodie Puppies Anti-Bacterial Pet Wet Wipes for Dogs, Puppies, & Pets with Fresh Apple Scent 6"x 8" - Pack of 100 Wipes |(....	74613	29	public/uploads/images/Foodie_Puppies_Anti_Bacterial_Pet_Wet_Wipes_for_Dogs__Puppies____Pets_with_Fresh_Apple_Scent_6_x_8____Pack_of_100_Wipes______.jpg	2025-11-01 17:08:09.848689	2025-11-01 17:08:09.848689	\N
204	21	MS Pet House Rawhide Dog Chew Bone For Young Dogs, Beef Flavor (3 Inches Pack of 36 Bones)	This is a generic description for MS Pet House Rawhide Dog Chew Bone For Young Dogs, Beef Flavor (3 Inches Pack of 36 Bones).	86768	31	public/uploads/images/MS_Pet_House_Rawhide_Dog_Chew_Bone_For_Young_Dogs__Beef_Flavor__3_Inches_Pack_of_36_Bones_.jpg	2025-11-01 17:08:09.903266	2025-11-01 17:08:09.903266	\N
205	9	Pedigree PRO Adult Dry Dog Food for Large Breed Active Dog, 3kg Pack	This is a generic description for Pedigree PRO Adult Dry Dog Food for Large Breed Active Dog, 3kg Pack.	195228	9	public/uploads/images/Pedigree_PRO_Adult_Dry_Dog_Food_for_Large_Breed_Active_Dog__3kg_Pack.jpg	2025-11-01 17:08:09.962802	2025-11-01 17:08:09.962802	\N
206	3	Royal Canin Labrador Pellet Adult Dog Food, Meat Flavor, 3 Kg	This is a generic description for Royal Canin Labrador Pellet Adult Dog Food, Meat Flavor, 3 Kg.	437580	40	public/uploads/images/Royal_Canin_Labrador_Pellet_Adult_Dog_Food__Meat_Flavor__3_Kg.jpg	2025-11-01 17:08:10.018643	2025-11-01 17:08:10.018643	\N
207	10	PETLICIOUS & MORE Adult Natural Twisted Rawhide Chew Sticks For Dog, Beef (1000 Gm)	This is a generic description for PETLICIOUS & MORE Adult Natural Twisted Rawhide Chew Sticks For Dog, Beef (1000 Gm).	93313	27	public/uploads/images/PETLICIOUS___MORE_Adult_Natural_Twisted_Rawhide_Chew_Sticks_For_Dog__Beef__1000_Gm_.jpg	2025-11-01 17:08:10.083408	2025-11-01 17:08:10.083408	\N
208	4	Peggy 11 Adjustable Pet Feeder Raised Dog Food Bowl, Water Bowls, Dog Feeding Station H-Base Double Bowl Stand Two Stainle...	This is a generic description for Peggy 11 Adjustable Pet Feeder Raised Dog Food Bowl, Water Bowls, Dog Feeding Station H-Base Double Bowl Stand Two Stainle....	117623	42	public/uploads/images/Peggy_11_Adjustable_Pet_Feeder_Raised_Dog_Food_Bowl__Water_Bowls__Dog_Feeding_Station_H_Base_Double_Bowl_Stand_Two_Stainle___.jpg	2025-11-01 17:08:10.135089	2025-11-01 17:08:10.135089	\N
209	9	Medfly Healthcare Defender Plus Dewormer for Dogs Of All Life Stages (10 Tablets)	This is a generic description for Medfly Healthcare Defender Plus Dewormer for Dogs Of All Life Stages (10 Tablets).	64515	45	public/uploads/images/Medfly_Healthcare_Defender_Plus_Dewormer_for_Dogs_Of_All_Life_Stages__10_Tablets_.jpg	2025-11-01 17:08:10.190956	2025-11-01 17:08:10.190956	\N
210	7	AmazonBasics Two Door Top Load Pet Kennel (23-inch)	This is a generic description for AmazonBasics Two Door Top Load Pet Kennel (23-inch).	299013	31	public/uploads/images/AmazonBasics_Two_Door_Top_Load_Pet_Kennel__23_inch_.jpg	2025-11-01 17:08:10.244655	2025-11-01 17:08:10.244655	\N
211	11	Drools Absolute Calcium Tablet- Dog Supplement, 50 Pieces	This is a generic description for Drools Absolute Calcium Tablet- Dog Supplement, 50 Pieces.	44319	49	public/uploads/images/Drools_Absolute_Calcium_Tablet__Dog_Supplement__50_Pieces.jpg	2025-11-01 17:08:10.296745	2025-11-01 17:08:10.296745	\N
212	10	24x7 eMall Dog K9 Police Dog Harness Vest with Hook and Loop Straps and Handle and Adjustable (XL- 28-38 Inch Girth, Black)	This is a generic description for 24x7 eMall Dog K9 Police Dog Harness Vest with Hook and Loop Straps and Handle and Adjustable (XL- 28-38 Inch Girth, Black).	79475	15	public/uploads/images/24x7_eMall_Dog_K9_Police_Dog_Harness_Vest_with_Hook_and_Loop_Straps_and_Handle_and_Adjustable__XL__28_38_Inch_Girth__Black_.jpg	2025-11-01 17:08:10.349693	2025-11-01 17:08:10.349693	\N
213	3	Petology Professional Automatic Rechargeable Pet Hair Trimmer with Extra Battery for Dogs, Multicolor	This is a generic description for Petology Professional Automatic Rechargeable Pet Hair Trimmer with Extra Battery for Dogs, Multicolor.	373813	46	public/uploads/images/Petology_Professional_Automatic_Rechargeable_Pet_Hair_Trimmer_with_Extra_Battery_for_Dogs__Multicolor.jpg	2025-11-01 17:08:10.40358	2025-11-01 17:08:10.40358	\N
214	4	Drools Focus Puppy Super Premium Dry Dog Food, Chicken Flavor, 4kg	This is a generic description for Drools Focus Puppy Super Premium Dry Dog Food, Chicken Flavor, 4kg.	316217	8	public/uploads/images/Drools_Focus_Puppy_Super_Premium_Dry_Dog_Food__Chicken_Flavor__4kg.jpg	2025-11-01 17:08:10.457673	2025-11-01 17:08:10.457673	\N
215	18	Foodie Puppies Natural Latex Rubber Squeaky Ball Dog Toy - (Claw Ball) Small to Medium Dogs & Puppy | Durable, Cute Puppy ...	This is a generic description for Foodie Puppies Natural Latex Rubber Squeaky Ball Dog Toy - (Claw Ball) Small to Medium Dogs & Puppy | Durable, Cute Puppy ....	26180	37	public/uploads/images/Foodie_Puppies_Natural_Latex_Rubber_Squeaky_Ball_Dog_Toy____Claw_Ball__Small_to_Medium_Dogs___Puppy___Durable__Cute_Puppy____.jpg	2025-11-01 17:08:10.516665	2025-11-01 17:08:10.516665	\N
216	7	AmazonBasics Pet Training Pads with Leak-Proof Quick-Dry Design, for Small Dogs and Puppies, Regular, 100 Count	This is a generic description for AmazonBasics Pet Training Pads with Leak-Proof Quick-Dry Design, for Small Dogs and Puppies, Regular, 100 Count.	250393	28	public/uploads/images/AmazonBasics_Pet_Training_Pads_with_Leak_Proof_Quick_Dry_Design__for_Small_Dogs_and_Puppies__Regular__100_Count.jpg	2025-11-01 17:08:10.588087	2025-11-01 17:08:10.588087	\N
217	14	Meat Up 100% Veg Dry Adult Dog Food, Vegetable Flavor, 3kg (Buy 1 Get 1 Free)	This is a generic description for Meat Up 100% Veg Dry Adult Dog Food, Vegetable Flavor, 3kg (Buy 1 Get 1 Free).	4573	9	public/uploads/images/Meat_Up_100__Veg_Dry_Adult_Dog_Food__Vegetable_Flavor__3kg__Buy_1_Get_1_Free_.jpg	2025-11-01 17:08:10.644083	2025-11-01 17:08:10.644083	\N
218	17	Purepet Chicken & Veg Puppy Dry Dog Food , 10kg	This is a generic description for Purepet Chicken & Veg Puppy Dry Dog Food , 10kg.	201773	25	public/uploads/images/Purepet_Chicken___Veg_Puppy_Dry_Dog_Food___10kg.jpg	2025-11-01 17:08:10.70031	2025-11-01 17:08:10.70031	\N
219	23	Neville Pet Hair Remover - Best dog accessories for puppy - dog hair remover - Lint Remover Roller for dog Fur - Dog & Cat...	This is a generic description for Neville Pet Hair Remover - Best dog accessories for puppy - dog hair remover - Lint Remover Roller for dog Fur - Dog & Cat....	93313	18	public/uploads/images/Neville_Pet_Hair_Remover___Best_dog_accessories_for_puppy___dog_hair_remover___Lint_Remover_Roller_for_dog_Fur___Dog___Cat___.jpg	2025-11-01 17:08:10.754535	2025-11-01 17:08:10.754535	\N
220	26	Pedigree Dry Dog Food for Puppy, Meat & Milk Flavour, 20kg Pack	This is a generic description for Pedigree Dry Dog Food for Puppy, Meat & Milk Flavour, 20kg Pack.	675444	45	public/uploads/images/Pedigree_Dry_Dog_Food_for_Puppy__Meat___Milk_Flavour__20kg_Pack.jpg	2025-11-01 17:08:10.826618	2025-11-01 17:08:10.826618	\N
221	27	Redmi 10 Power (Power Black, 8GB RAM, 128GB Storage)	This is a generic description for Redmi 10 Power (Power Black, 8GB RAM, 128GB Storage).	2056813	12	public/uploads/images/Redmi_10_Power__Power_Black__8GB_RAM__128GB_Storage_.jpg	2025-11-01 17:08:10.881129	2025-11-01 17:08:10.881129	\N
222	3	OnePlus Nord CE 2 Lite 5G (Blue Tide, 6GB RAM, 128GB Storage)	This is a generic description for OnePlus Nord CE 2 Lite 5G (Blue Tide, 6GB RAM, 128GB Storage).	3552813	40	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Blue_Tide__6GB_RAM__128GB_Storage_.jpg	2025-11-01 17:08:10.937996	2025-11-01 17:08:10.937996	\N
223	27	OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs...	This is a generic description for OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs....	373813	19	public/uploads/images/OnePlus_Bullets_Z2_Bluetooth_Wireless_in_Ear_Earphones_with_Mic__Bombastic_Bass___12_4_Mm_Drivers__10_Mins_Charge___20_Hrs___.jpg	2025-11-01 17:08:10.993754	2025-11-01 17:08:10.993754	\N
224	18	Samsung Galaxy M33 5G (Mystique Green, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapte...	This is a generic description for Samsung Galaxy M33 5G (Mystique Green, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapte....	2991813	13	public/uploads/images/Samsung_Galaxy_M33_5G__Mystique_Green__6GB__128GB_Storage____6000mAh_Battery___Upto_12GB_RAM_with_RAM_Plus___Travel_Adapte___.jpg	2025-11-01 17:08:11.047704	2025-11-01 17:08:11.047704	\N
225	13	OnePlus Nord CE 2 Lite 5G (Black Dusk, 6GB RAM, 128GB Storage)	This is a generic description for OnePlus Nord CE 2 Lite 5G (Black Dusk, 6GB RAM, 128GB Storage).	3552813	34	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Black_Dusk__6GB_RAM__128GB_Storage_.jpg	2025-11-01 17:08:11.099438	2025-11-01 17:08:11.099438	\N
226	4	Redmi 10 Power (Sporty Orange, 8GB RAM, 128GB Storage)	This is a generic description for Redmi 10 Power (Sporty Orange, 8GB RAM, 128GB Storage).	2056813	12	public/uploads/images/Redmi_10_Power__Sporty_Orange__8GB_RAM__128GB_Storage_.jpg	2025-11-01 17:08:11.150457	2025-11-01 17:08:11.150457	\N
227	22	boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with mic, 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Ga...	This is a generic description for boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with mic, 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Ga....	242913	47	public/uploads/images/boAt_Airdopes_141_Bluetooth_Truly_Wireless_in_Ear_Earbuds_with_mic__42H_Playtime__Beast_Mode_Low_Latency_Upto_80ms__for_Ga___.jpg	2025-11-01 17:08:11.204314	2025-11-01 17:08:11.204314	\N
228	11	Apple 20W USB-C Power Adapter (for iPhone, iPad & AirPods)	This is a generic description for Apple 20W USB-C Power Adapter (for iPhone, iPad & AirPods).	297143	20	public/uploads/images/Apple_20W_USB_C_Power_Adapter__for_iPhone__iPad___AirPods_.jpg	2025-11-01 17:08:11.264681	2025-11-01 17:08:11.264681	\N
229	29	Fire-Boltt Ninja Call Pro Plus 1.83" Smart Watch with Bluetooth Calling, AI Voice Assistance, 100 Sports Modes IP67 Ratin...	This is a generic description for Fire-Boltt Ninja Call Pro Plus 1.83" Smart Watch with Bluetooth Calling, AI Voice Assistance, 100 Sports Modes IP67 Ratin....	336413	9	public/uploads/images/Fire_Boltt_Ninja_Call_Pro_Plus_1_83__Smart_Watch_with_Bluetooth_Calling__AI_Voice_Assistance__100_Sports_Modes_IP67_Ratin___.jpg	2025-11-01 17:08:11.336339	2025-11-01 17:08:11.336339	\N
230	24	Samsung Galaxy M33 5G (Emerald Brown, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapter...	This is a generic description for Samsung Galaxy M33 5G (Emerald Brown, 6GB, 128GB Storage) | 6000mAh Battery | Upto 12GB RAM with RAM Plus | Travel Adapter....	2991813	46	public/uploads/images/Samsung_Galaxy_M33_5G__Emerald_Brown__6GB__128GB_Storage____6000mAh_Battery___Upto_12GB_RAM_with_RAM_Plus___Travel_Adapter___.jpg	2025-11-01 17:08:11.39652	2025-11-01 17:08:11.39652	\N
231	10	realme narzo 50A Prime (Flash Black, 4GB RAM+64GB Storage) Full High Definition+ Display |50MP AI Triple Camera| Charger I...	This is a generic description for realme narzo 50A Prime (Flash Black, 4GB RAM+64GB Storage) Full High Definition+ Display |50MP AI Triple Camera| Charger I....	1823063	39	public/uploads/images/realme_narzo_50A_Prime__Flash_Black__4GB_RAM_64GB_Storage__Full_High_Definition__Display__50MP_AI_Triple_Camera__Charger_I___.jpg	2025-11-01 17:08:11.448301	2025-11-01 17:08:11.448301	\N
232	13	Redmi A1 (Light Blue, 2GB RAM, 32GB Storage) | Segment Best AI Dual Cam | 5000mAh Battery | Leather Texture Design | Andro...	This is a generic description for Redmi A1 (Light Blue, 2GB RAM, 32GB Storage) | Segment Best AI Dual Cam | 5000mAh Battery | Leather Texture Design | Andro....	1103113	20	public/uploads/images/Redmi_A1__Light_Blue__2GB_RAM__32GB_Storage____Segment_Best_AI_Dual_Cam___5000mAh_Battery___Leather_Texture_Design___Andro___.jpg	2025-11-01 17:08:11.506396	2025-11-01 17:08:11.506396	\N
233	15	OnePlus Nord CE 2 Lite 5G (Blue Tide, 8GB RAM, 128GB Storage)	This is a generic description for OnePlus Nord CE 2 Lite 5G (Blue Tide, 8GB RAM, 128GB Storage).	3926813	25	public/uploads/images/OnePlus_Nord_CE_2_Lite_5G__Blue_Tide__8GB_RAM__128GB_Storage_.jpg	2025-11-01 17:08:11.558649	2025-11-01 17:08:11.558649	\N
234	3	boAt Airdopes Atom 81 True Wireless in Ear Earbuds with Upto 50H Playtime, Quad Mics ENx Tech, 13MM Drivers, Beast Mode(50...	This is a generic description for boAt Airdopes Atom 81 True Wireless in Ear Earbuds with Upto 50H Playtime, Quad Mics ENx Tech, 13MM Drivers, Beast Mode(50....	242913	18	public/uploads/images/boAt_Airdopes_Atom_81_True_Wireless_in_Ear_Earbuds_with_Upto_50H_Playtime__Quad_Mics_ENx_Tech__13MM_Drivers__Beast_Mode_50___.jpg	2025-11-01 17:08:11.611952	2025-11-01 17:08:11.611952	\N
235	30	boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Gaming,...	This is a generic description for boAt Airdopes 141 Bluetooth Truly Wireless in Ear Earbuds with 42H Playtime, Beast Mode(Low Latency Upto 80ms) for Gaming,....	242913	17	public/uploads/images/boAt_Airdopes_141_Bluetooth_Truly_Wireless_in_Ear_Earbuds_with_42H_Playtime__Beast_Mode_Low_Latency_Upto_80ms__for_Gaming____.jpg	2025-11-01 17:08:11.698069	2025-11-01 17:08:11.698069	\N
236	28	boAt BassHeads 100 in-Ear Wired Headphones with Mic (Black)	This is a generic description for boAt BassHeads 100 in-Ear Wired Headphones with Mic (Black).	74613	15	public/uploads/images/boAt_BassHeads_100_in_Ear_Wired_Headphones_with_Mic__Black_.jpg	2025-11-01 17:08:11.75069	2025-11-01 17:08:11.75069	\N
237	20	boAt Rockerz 330 Bluetooth Wireless in Ear Earphones with mic, Upto 30 Hours Playtime, ASAP Charge, Signature Sound, Dual ...	This is a generic description for boAt Rockerz 330 Bluetooth Wireless in Ear Earphones with mic, Upto 30 Hours Playtime, ASAP Charge, Signature Sound, Dual ....	205513	22	public/uploads/images/boAt_Rockerz_330_Bluetooth_Wireless_in_Ear_Earphones_with_mic__Upto_30_Hours_Playtime__ASAP_Charge__Signature_Sound__Dual____.jpg	2025-11-01 17:08:11.805669	2025-11-01 17:08:11.805669	\N
238	13	Lapster 5-in-1 Multi-Function Laptop Cleaning Brush/Keyboard Cleaning kit/Gadget Cleaning kit Gap Duster Key-Cap Puller fo...	This is a generic description for Lapster 5-in-1 Multi-Function Laptop Cleaning Brush/Keyboard Cleaning kit/Gadget Cleaning kit Gap Duster Key-Cap Puller fo....	18139	7	public/uploads/images/Lapster_5_in_1_Multi_Function_Laptop_Cleaning_Brush_Keyboard_Cleaning_kit_Gadget_Cleaning_kit_Gap_Duster_Key_Cap_Puller_fo___.jpg	2025-11-01 17:08:11.857185	2025-11-01 17:08:11.857185	\N
239	24	boAt Wave Call Smart Watch, Smart Talk with Advanced Dedicated Bluetooth Calling Chip, 1.69 HD Display with 550 NITS & 70%...	This is a generic description for boAt Wave Call Smart Watch, Smart Talk with Advanced Dedicated Bluetooth Calling Chip, 1.69 HD Display with 550 NITS & 70%....	373813	44	public/uploads/images/boAt_Wave_Call_Smart_Watch__Smart_Talk_with_Advanced_Dedicated_Bluetooth_Calling_Chip__1_69_HD_Display_with_550_NITS___70____.jpg	2025-11-01 17:08:11.909075	2025-11-01 17:08:11.909075	\N
240	17	OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs...	This is a generic description for OnePlus Bullets Z2 Bluetooth Wireless in Ear Earphones with Mic, Bombastic Bass - 12.4 Mm Drivers, 10 Mins Charge - 20 Hrs....	373813	22	public/uploads/images/OnePlus_Bullets_Z2_Bluetooth_Wireless_in_Ear_Earphones_with_Mic__Bombastic_Bass___12_4_Mm_Drivers__10_Mins_Charge___20_Hrs___.jpg	2025-11-01 17:08:11.961005	2025-11-01 17:08:11.961005	\N
241	25	Godrej aer Matic Kit (Machine + 1 Refill) - Automatic Room Fresheners with Flexi Control Spray | Violet Valley Bloom | 220...	This is a generic description for Godrej aer Matic Kit (Machine + 1 Refill) - Automatic Room Fresheners with Flexi Control Spray | Violet Valley Bloom | 220....	87142	13	public/uploads/images/Godrej_aer_Matic_Kit__Machine___1_Refill____Automatic_Room_Fresheners_with_Flexi_Control_Spray___Violet_Valley_Bloom___220___.jpg	2025-11-01 17:08:12.013131	2025-11-01 17:08:12.013131	\N
242	1	Presto! Oxo-Biodegradable Garbage Bags, Large (24 x 32 inches) - 15 bags/roll (Pack of 6, Black)	This is a generic description for Presto! Oxo-Biodegradable Garbage Bags, Large (24 x 32 inches) - 15 bags/roll (Pack of 6, Black).	65263	34	public/uploads/images/Presto__Oxo_Biodegradable_Garbage_Bags__Large__24_x_32_inches____15_bags_roll__Pack_of_6__Black_.jpg	2025-11-01 17:08:12.066952	2025-11-01 17:08:12.066952	\N
243	12	Happilo 100% Natural Premium 200g Whole Cashews | Whole Crunchy Cashew | Premium Kaju nuts | Nutritious & Delicious | Glut...	This is a generic description for Happilo 100% Natural Premium 200g Whole Cashews | Whole Crunchy Cashew | Premium Kaju nuts | Nutritious & Delicious | Glut....	37213	15	public/uploads/images/Happilo_100__Natural_Premium_200g_Whole_Cashews___Whole_Crunchy_Cashew___Premium_Kaju_nuts___Nutritious___Delicious___Glut___.jpg	2025-11-01 17:08:12.12171	2025-11-01 17:08:12.12171	\N
244	7	beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display...	This is a generic description for beatXP Kitchen Scale Multipurpose Portable Electronic Digital Weighing Scale | Weight Machine With Back light LCD Display....	74613	29	public/uploads/images/beatXP_Kitchen_Scale_Multipurpose_Portable_Electronic_Digital_Weighing_Scale___Weight_Machine_With_Back_light_LCD_Display___.jpg	2025-11-01 17:08:12.18261	2025-11-01 17:08:12.18261	\N
245	11	Dettol Antiseptic Liquid for First Aid , Surface Disinfection and Personal Hygiene , 1000ml	This is a generic description for Dettol Antiseptic Liquid for First Aid , Surface Disinfection and Personal Hygiene , 1000ml.	63954	10	public/uploads/images/Dettol_Antiseptic_Liquid_for_First_Aid___Surface_Disinfection_and_Personal_Hygiene___1000ml.jpg	2025-11-01 17:08:12.245845	2025-11-01 17:08:12.245845	\N
246	7	Scotch Double Sided Heavy Duty Tape(1m holds 4.5Kgs) for indoor hanging applications (Photo frames, Mirrors, Key Holders, ...	This is a generic description for Scotch Double Sided Heavy Duty Tape(1m holds 4.5Kgs) for indoor hanging applications (Photo frames, Mirrors, Key Holders, ....	26928	7	public/uploads/images/Scotch_Double_Sided_Heavy_Duty_Tape_1m_holds_4_5Kgs__for_indoor_hanging_applications__Photo_frames__Mirrors__Key_Holders_____.jpg	2025-11-01 17:08:12.30388	2025-11-01 17:08:12.30388	\N
247	28	Good knight Gold Flash, Mosquito Repellent Refill | 45ml each (Pack of 4)	This is a generic description for Good knight Gold Flash, Mosquito Repellent Refill | 45ml each (Pack of 4).	51425	47	public/uploads/images/Good_knight_Gold_Flash__Mosquito_Repellent_Refill___45ml_each__Pack_of_4_.jpg	2025-11-01 17:08:12.36001	2025-11-01 17:08:12.36001	\N
248	18	Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White	This is a generic description for Bajaj DX-6 1000W Dry Iron with Advance Soleplate and Anti-bacterial German Coating Technology, White.	116875	40	public/uploads/images/Bajaj_DX_6_1000W_Dry_Iron_with_Advance_Soleplate_and_Anti_bacterial_German_Coating_Technology__White.jpg	2025-11-01 17:08:12.416258	2025-11-01 17:08:12.416258	\N
249	30	Maggi 2-Minute Masala Instant Noodles, 420 grams Pouch	This is a generic description for Maggi 2-Minute Masala Instant Noodles, 420 grams Pouch.	4308	13	public/uploads/images/Maggi_2_Minute_Masala_Instant_Noodles__420_grams_Pouch.jpg	2025-11-01 17:08:12.467862	2025-11-01 17:08:12.467862	\N
250	26	STRIFF Adjustable Laptop Tabletop Stand Patented Riser Ventilated Portable Foldable Compatible with MacBook Notebook Table...	This is a generic description for STRIFF Adjustable Laptop Tabletop Stand Patented Riser Ventilated Portable Foldable Compatible with MacBook Notebook Table....	72743	36	public/uploads/images/STRIFF_Adjustable_Laptop_Tabletop_Stand_Patented_Riser_Ventilated_Portable_Foldable_Compatible_with_MacBook_Notebook_Table___.jpg	2025-11-01 17:08:12.573879	2025-11-01 17:08:12.573879	\N
251	20	Scotch-Brite 2-in-1 Bucket Spin Mop (Green, 2 Refills), 4 Pcs	This is a generic description for Scotch-Brite 2-in-1 Bucket Spin Mop (Green, 2 Refills), 4 Pcs.	201025	31	public/uploads/images/Scotch_Brite_2_in_1_Bucket_Spin_Mop__Green__2_Refills___4_Pcs.jpg	2025-11-01 17:08:12.628942	2025-11-01 17:08:12.628942	\N
252	3	Tosaa Dry Fruit Cutter, Slicer, Grinder, Chocolate Cutter and Butter Slicer with 3 in 1 Blade, Almonds, Cashews- Color May...	This is a generic description for Tosaa Dry Fruit Cutter, Slicer, Grinder, Chocolate Cutter and Butter Slicer with 3 in 1 Blade, Almonds, Cashews- Color May....	16830	44	public/uploads/images/Tosaa_Dry_Fruit_Cutter__Slicer__Grinder__Chocolate_Cutter_and_Butter_Slicer_with_3_in_1_Blade__Almonds__Cashews__Color_May___.jpg	2025-11-01 17:08:12.685257	2025-11-01 17:08:12.685257	\N
253	18	Dettol Skincare Moisturizing Bathing Soap Bar With Glycerine (Buy 4 Get 1 Free - 125G Each), Combo Offer On Bath Soap	This is a generic description for Dettol Skincare Moisturizing Bathing Soap Bar With Glycerine (Buy 4 Get 1 Free - 125G Each), Combo Offer On Bath Soap.	52734	19	public/uploads/images/Dettol_Skincare_Moisturizing_Bathing_Soap_Bar_With_Glycerine__Buy_4_Get_1_Free___125G_Each___Combo_Offer_On_Bath_Soap.jpg	2025-11-01 17:08:13.758171	2025-11-01 17:08:13.758171	\N
254	30	Involve Your Senses One Musk Organic Car Perfume Bar, Involve Your Senses Strong Fiber Air Freshener to Freshen'up Your Ca...	This is a generic description for Involve Your Senses One Musk Organic Car Perfume Bar, Involve Your Senses Strong Fiber Air Freshener to Freshen'up Your Ca....	57409	41	public/uploads/images/Involve_Your_Senses_One_Musk_Organic_Car_Perfume_Bar__Involve_Your_Senses_Strong_Fiber_Air_Freshener_to_Freshen_up_Your_Ca___.jpg	2025-11-01 17:08:13.810863	2025-11-01 17:08:13.810863	\N
255	18	Sunfeast Dark Fantasy Choco Fills, 300g, Original Filled Cookies with Choco Crème	This is a generic description for Sunfeast Dark Fantasy Choco Fills, 300g, Original Filled Cookies with Choco Crème.	25993	9	public/uploads/images/Sunfeast_Dark_Fantasy_Choco_Fills__300g__Original_Filled_Cookies_with_Choco_Cr__me.jpg	2025-11-01 17:08:13.869132	2025-11-01 17:08:13.869132	\N
256	1	Recron Certified Dream Fibre Pillow (16X24, Fiber;Microfiber, White, Pack Of 2)	This is a generic description for Recron Certified Dream Fibre Pillow (16X24, Fiber;Microfiber, White, Pack Of 2).	80223	11	public/uploads/images/Recron_Certified_Dream_Fibre_Pillow__16X24__Fiber_Microfiber__White__Pack_Of_2_.jpg	2025-11-01 17:08:13.9328	2025-11-01 17:08:13.9328	\N
257	28	Dettol Liquid Disinfectant for Floor Cleaner, Surface Disinfection , Personal Hygiene (Lime Fresh , 1L)	This is a generic description for Dettol Liquid Disinfectant for Floor Cleaner, Surface Disinfection , Personal Hygiene (Lime Fresh , 1L).	57035	6	public/uploads/images/Dettol_Liquid_Disinfectant_for_Floor_Cleaner__Surface_Disinfection___Personal_Hygiene__Lime_Fresh___1L_.jpg	2025-11-01 17:08:13.989067	2025-11-01 17:08:13.989067	\N
258	2	Scotch-Brite Rubber Heavy Duty Hand gloves for Dishwashing, gardening, kitchen cleaning ( Inner cotton lining for comfor...	This is a generic description for Scotch-Brite Rubber Heavy Duty Hand gloves for Dishwashing, gardening, kitchen cleaning ( Inner cotton lining for comfor....	28985	34	public/uploads/images/Scotch_Brite_Rubber_Heavy_Duty_Hand_gloves_for_Dishwashing__gardening__kitchen_cleaning___Inner_cotton_lining_for_comfor___.jpg	2025-11-01 17:08:14.046348	2025-11-01 17:08:14.046348	\N
259	30	GM 3060 E-Book 4 + 1 Power Strip 240 Volts with Master Switch, Indicator, Safety Shutter & 4 International sockets, Red & ...	This is a generic description for GM 3060 E-Book 4 + 1 Power Strip 240 Volts with Master Switch, Indicator, Safety Shutter & 4 International sockets, Red & ....	85833	46	public/uploads/images/GM_3060_E_Book_4___1_Power_Strip_240_Volts_with_Master_Switch__Indicator__Safety_Shutter___4_International_sockets__Red______.jpg	2025-11-01 17:08:14.101341	2025-11-01 17:08:14.101341	\N
324	19	Campus Women's Alexa Running Shoes	This is a generic description for Campus Women's Alexa Running Shoes.	165121	41	public/uploads/images/Campus_Women_s_Alexa_Running_Shoes.jpg	2025-11-01 17:08:17.824376	2025-11-01 17:08:17.824376	\N
260	18	Wakefit Height Adjustable Hollow Fibre Sleeping Pillow with Zip | Set of 2 (White and Grey,  27 x 16 Inches) 3 Months Warr...	This is a generic description for Wakefit Height Adjustable Hollow Fibre Sleeping Pillow with Zip | Set of 2 (White and Grey,  27 x 16 Inches) 3 Months Warr....	147356	17	public/uploads/images/Wakefit_Height_Adjustable_Hollow_Fibre_Sleeping_Pillow_with_Zip___Set_of_2__White_and_Grey____27_x_16_Inches__3_Months_Warr___.jpg	2025-11-01 17:08:14.156139	2025-11-01 17:08:14.156139	\N
261	20	LAKMÉ Face It Compact, Marble, 9 g	This is a generic description for LAKMÉ Face It Compact, Marble, 9 g.	28611	50	public/uploads/images/LAKM___Face_It_Compact__Marble__9_g.jpg	2025-11-01 17:08:14.210466	2025-11-01 17:08:14.210466	\N
262	23	Colorbar cosmetics Intensely Rich Kajal-Creatively, Black, 0.30 g	This is a generic description for Colorbar cosmetics Intensely Rich Kajal-Creatively, Black, 0.30 g.	20570	14	public/uploads/images/Colorbar_cosmetics_Intensely_Rich_Kajal_Creatively__Black__0_30_g.jpg	2025-11-01 17:08:14.264251	2025-11-01 17:08:14.264251	\N
263	25	Swiss Beauty Bold Matte Lipliner Pencil Set | Long Stay | Smudge Free | Waterproof | Creamy Lip Liner Pencil| Multi Color,...	This is a generic description for Swiss Beauty Bold Matte Lipliner Pencil Set | Long Stay | Smudge Free | Waterproof | Creamy Lip Liner Pencil| Multi Color,....	92939	19	public/uploads/images/Swiss_Beauty_Bold_Matte_Lipliner_Pencil_Set___Long_Stay___Smudge_Free___Waterproof___Creamy_Lip_Liner_Pencil__Multi_Color____.jpg	2025-11-01 17:08:14.320153	2025-11-01 17:08:14.320153	\N
264	25	Lakme Eyebrow Pencil, Black, 2 g	This is a generic description for Lakme Eyebrow Pencil, Black, 2 g.	12716	28	public/uploads/images/Lakme_Eyebrow_Pencil__Black__2_g.jpg	2025-11-01 17:08:14.373049	2025-11-01 17:08:14.373049	\N
265	21	Just Herbs Ayurvedic Liquid Lipstick Kit Set of 5 with Long Lasting, Hydrating & Lightweight Lip Colour, Nudes & Browns - ...	This is a generic description for Just Herbs Ayurvedic Liquid Lipstick Kit Set of 5 with Long Lasting, Hydrating & Lightweight Lip Colour, Nudes & Browns - ....	97427	35	public/uploads/images/Just_Herbs_Ayurvedic_Liquid_Lipstick_Kit_Set_of_5_with_Long_Lasting__Hydrating___Lightweight_Lip_Colour__Nudes___Browns______.jpg	2025-11-01 17:08:14.42736	2025-11-01 17:08:14.42736	\N
266	8	Maybelline New York Eyeliner Glossy Finish, Intense Colour, Long-lasting, 36Hr wear, Lasting Drama Gel Eyeliner,2.5g Black	This is a generic description for Maybelline New York Eyeliner Glossy Finish, Intense Colour, Long-lasting, 36Hr wear, Lasting Drama Gel Eyeliner,2.5g Black.	75735	5	public/uploads/images/Maybelline_New_York_Eyeliner_Glossy_Finish__Intense_Colour__Long_lasting__36Hr_wear__Lasting_Drama_Gel_Eyeliner_2_5g_Black.jpg	2025-11-01 17:08:14.478454	2025-11-01 17:08:14.478454	\N
267	10	Lakmé 9 To 5 Flawless Matte Complexion Compact Powder, Melon, Absorbs Oil, Conceals & Gives Radiant Skin - All Day Matte F...	This is a generic description for Lakmé 9 To 5 Flawless Matte Complexion Compact Powder, Melon, Absorbs Oil, Conceals & Gives Radiant Skin - All Day Matte F....	91630	35	public/uploads/images/Lakm___9_To_5_Flawless_Matte_Complexion_Compact_Powder__Melon__Absorbs_Oil__Conceals___Gives_Radiant_Skin___All_Day_Matte_F___.jpg	2025-11-01 17:08:14.533217	2025-11-01 17:08:14.533217	\N
268	19	Jaquline USA Onestroke Super Black Kajal Twin Pack, Smudge Proof, Water Proof, Black, Matte Finish (Pack Of 2)	This is a generic description for Jaquline USA Onestroke Super Black Kajal Twin Pack, Smudge Proof, Water Proof, Black, Matte Finish (Pack Of 2).	22627	15	public/uploads/images/Jaquline_USA_Onestroke_Super_Black_Kajal_Twin_Pack__Smudge_Proof__Water_Proof__Black__Matte_Finish__Pack_Of_2_.jpg	2025-11-01 17:08:14.591737	2025-11-01 17:08:14.591737	\N
269	2	The Derma Co 2% Niacinamide Hydrating BB Cream with SPF 30 PA++ Enriched with 1% Hyaluronic Acid Complex & Aquaxyl™ - 30 g	This is a generic description for The Derma Co 2% Niacinamide Hydrating BB Cream with SPF 30 PA++ Enriched with 1% Hyaluronic Acid Complex & Aquaxyl™ - 30 g.	67694	48	public/uploads/images/The_Derma_Co_2__Niacinamide_Hydrating_BB_Cream_with_SPF_30_PA___Enriched_with_1__Hyaluronic_Acid_Complex___Aquaxyl______30_g.jpg	2025-11-01 17:08:14.660334	2025-11-01 17:08:14.660334	\N
270	10	LAKMÉ Eyeconic Kajal, 0.35g, Deep Black New Matte Finish	This is a generic description for LAKMÉ Eyeconic Kajal, 0.35g, Deep Black New Matte Finish.	29733	11	public/uploads/images/LAKM___Eyeconic_Kajal__0_35g__Deep_Black_New_Matte_Finish.jpg	2025-11-01 17:08:14.710599	2025-11-01 17:08:14.710599	\N
271	10	Wet n Wild Lipstick, Mocha (Matte)	This is a generic description for Wet n Wild Lipstick, Mocha (Matte).	60775	15	public/uploads/images/Wet_n_Wild_Lipstick__Mocha__Matte_.jpg	2025-11-01 17:08:14.772512	2025-11-01 17:08:14.772512	\N
272	9	MyGlamm Super Serum BB Cream - 201 Pine - 15gm | BB Cream with SPF 50 & Hyaluronic Acid | 24 Hr Long Lasting & Hydrating	This is a generic description for MyGlamm Super Serum BB Cream - 201 Pine - 15gm | BB Cream with SPF 50 & Hyaluronic Acid | 24 Hr Long Lasting & Hydrating.	32538	18	public/uploads/images/MyGlamm_Super_Serum_BB_Cream___201_Pine___15gm___BB_Cream_with_SPF_50___Hyaluronic_Acid___24_Hr_Long_Lasting___Hydrating.jpg	2025-11-01 17:08:14.825541	2025-11-01 17:08:14.825541	\N
273	29	Pond's Natural Glow Face Powder, Pink Glow - 30G	This is a generic description for Pond's Natural Glow Face Powder, Pink Glow - 30G.	7051	48	public/uploads/images/Pond_s_Natural_Glow_Face_Powder__Pink_Glow___30G.jpg	2025-11-01 17:08:14.886015	2025-11-01 17:08:14.886015	\N
274	30	MINISO Synthetic Bristle Makeup Brush Set- Pink, 7 Piece	This is a generic description for MINISO Synthetic Bristle Makeup Brush Set- Pink, 7 Piece.	5272	35	public/uploads/images/MINISO_Synthetic_Bristle_Makeup_Brush_Set__Pink__7_Piece.jpg	2025-11-01 17:08:14.941123	2025-11-01 17:08:14.941123	\N
275	1	URBANMAC Blush Brush for Makeup, Foundation Brush for Face Blush Liquid Powder Foundation Blusher Brush for Blending Liqui...	This is a generic description for URBANMAC Blush Brush for Makeup, Foundation Brush for Face Blush Liquid Powder Foundation Blusher Brush for Blending Liqui....	61523	25	public/uploads/images/URBANMAC_Blush_Brush_for_Makeup__Foundation_Brush_for_Face_Blush_Liquid_Powder_Foundation_Blusher_Brush_for_Blending_Liqui___.jpg	2025-11-01 17:08:15.004252	2025-11-01 17:08:15.004252	\N
276	24	MyGlamm POPxo Makeup Collection No Drama, Mini Lip Kit Lipstick, Nude Lipstick, Crème Finish, Paraben Free, Long Lasting F...	This is a generic description for MyGlamm POPxo Makeup Collection No Drama, Mini Lip Kit Lipstick, Nude Lipstick, Crème Finish, Paraben Free, Long Lasting F....	32725	34	public/uploads/images/MyGlamm_POPxo_Makeup_Collection_No_Drama__Mini_Lip_Kit_Lipstick__Nude_Lipstick__Cr__me_Finish__Paraben_Free__Long_Lasting_F___.jpg	2025-11-01 17:08:15.067276	2025-11-01 17:08:15.067276	\N
277	12	Love Earth Lip Tint & Cheek Tint Multipot-Be The Change With Richness Of Jojoba Oil And Vitamin E For Lips, Eyelids & Chee...	This is a generic description for Love Earth Lip Tint & Cheek Tint Multipot-Be The Change With Richness Of Jojoba Oil And Vitamin E For Lips, Eyelids & Chee....	45815	40	public/uploads/images/Love_Earth_Lip_Tint___Cheek_Tint_Multipot_Be_The_Change_With_Richness_Of_Jojoba_Oil_And_Vitamin_E_For_Lips__Eyelids___Chee___.jpg	2025-11-01 17:08:15.126006	2025-11-01 17:08:15.126006	\N
278	8	Lakme Insta Eye Liner, Black Semi_Matte Finish, Water Resistant, Long-Lasting, 9 Ml	This is a generic description for Lakme Insta Eye Liner, Black Semi_Matte Finish, Water Resistant, Long-Lasting, 9 Ml.	20570	32	public/uploads/images/Lakme_Insta_Eye_Liner__Black_Semi_Matte_Finish__Water_Resistant__Long_Lasting__9_Ml.jpg	2025-11-01 17:08:15.180064	2025-11-01 17:08:15.180064	\N
279	8	Swiss Beauty Real MakeUp Base Hightlighting Primer| Skin-hydrating Poreless Primer with Natural Glow finish for Face makeu...	This is a generic description for Swiss Beauty Real MakeUp Base Hightlighting Primer| Skin-hydrating Poreless Primer with Natural Glow finish for Face makeu....	49368	43	public/uploads/images/Swiss_Beauty_Real_MakeUp_Base_Hightlighting_Primer__Skin_hydrating_Poreless_Primer_with_Natural_Glow_finish_for_Face_makeu___.jpg	2025-11-01 17:08:15.252382	2025-11-01 17:08:15.252382	\N
280	26	Plum Naturstudio All-Day-Wear Kohl Kajal, Matte Finish Black Brilliance With Free Sharpener, Smudge-Proof, Waterproof, 2-I...	This is a generic description for Plum Naturstudio All-Day-Wear Kohl Kajal, Matte Finish Black Brilliance With Free Sharpener, Smudge-Proof, Waterproof, 2-I....	63019	16	public/uploads/images/Plum_Naturstudio_All_Day_Wear_Kohl_Kajal__Matte_Finish_Black_Brilliance_With_Free_Sharpener__Smudge_Proof__Waterproof__2_I___.jpg	2025-11-01 17:08:15.3072	2025-11-01 17:08:15.3072	\N
281	6	Meat Up Chicken Flavour Real Chicken Dog Biscuit For All Life Stages, 1kg (Buy 1 Get 1 Free)	This is a generic description for Meat Up Chicken Flavour Real Chicken Dog Biscuit For All Life Stages, 1kg (Buy 1 Get 1 Free).	61336	35	public/uploads/images/Meat_Up_Chicken_Flavour_Real_Chicken_Dog_Biscuit_For_All_Life_Stages__1kg__Buy_1_Get_1_Free_.jpg	2025-11-01 17:08:15.370491	2025-11-01 17:08:15.370491	\N
282	13	Purepet Ocean Fish Adult Dry Cat Food, 1.2kg	This is a generic description for Purepet Ocean Fish Adult Dry Cat Food, 1.2kg.	33473	25	public/uploads/images/Purepet_Ocean_Fish_Adult_Dry_Cat_Food__1_2kg.jpg	2025-11-01 17:08:15.453259	2025-11-01 17:08:15.453259	\N
283	14	Purepet Mackerel Adult Dry Cat Food, 1.2 kg	This is a generic description for Purepet Mackerel Adult Dry Cat Food, 1.2 kg.	34595	18	public/uploads/images/Purepet_Mackerel_Adult_Dry_Cat_Food__1_2_kg.jpg	2025-11-01 17:08:15.513405	2025-11-01 17:08:15.513405	\N
284	10	Drools Chicken and Egg Adult Dry Dog Food, 3 kg with Free 1.2 kg	This is a generic description for Drools Chicken and Egg Adult Dry Dog Food, 3 kg with Free 1.2 kg.	115005	45	public/uploads/images/Drools_Chicken_and_Egg_Adult_Dry_Dog_Food__3_kg_with_Free_1_2_kg.jpg	2025-11-01 17:08:15.571939	2025-11-01 17:08:15.571939	\N
285	22	Pedigree Adult Dry Dog Food, Chicken & Vegetables Flavour, 3kg Pack	This is a generic description for Pedigree Adult Dry Dog Food, Chicken & Vegetables Flavour, 3kg Pack.	130152	36	public/uploads/images/Pedigree_Adult_Dry_Dog_Food__Chicken___Vegetables_Flavour__3kg_Pack.jpg	2025-11-01 17:08:15.627738	2025-11-01 17:08:15.627738	\N
286	27	Pedigree Adult Wet Dog Food, Chicken and Liver Chunks Flavour in Gravy with Vegetables, 15 Pouches (15 x 70g)	This is a generic description for Pedigree Adult Wet Dog Food, Chicken and Liver Chunks Flavour in Gravy with Vegetables, 15 Pouches (15 x 70g).	123420	21	public/uploads/images/Pedigree_Adult_Wet_Dog_Food__Chicken_and_Liver_Chunks_Flavour_in_Gravy_with_Vegetables__15_Pouches__15_x_70g_.jpg	2025-11-01 17:08:15.685218	2025-11-01 17:08:15.685218	\N
287	5	Pedigree Puppy Dry Dog Food, Chicken & Milk, 3kg Pack	This is a generic description for Pedigree Puppy Dry Dog Food, Chicken & Milk, 3kg Pack.	120802	39	public/uploads/images/Pedigree_Puppy_Dry_Dog_Food__Chicken___Milk__3kg_Pack.jpg	2025-11-01 17:08:15.739566	2025-11-01 17:08:15.739566	\N
288	21	Drools Absolute Calcium Bone Jar, Dog Treats For All Life Stages - 40 Pieces (600g)	This is a generic description for Drools Absolute Calcium Bone Jar, Dog Treats For All Life Stages - 40 Pieces (600g).	73117	26	public/uploads/images/Drools_Absolute_Calcium_Bone_Jar__Dog_Treats_For_All_Life_Stages___40_Pieces__600g_.jpg	2025-11-01 17:08:15.797419	2025-11-01 17:08:15.797419	\N
289	1	Drools Chicken and Egg Puppy Dry Dog Food, 3kg with Free 1.2kg	This is a generic description for Drools Chicken and Egg Puppy Dry Dog Food, 3kg with Free 1.2kg.	111078	40	public/uploads/images/Drools_Chicken_and_Egg_Puppy_Dry_Dog_Food__3kg_with_Free_1_2kg.jpg	2025-11-01 17:08:15.856098	2025-11-01 17:08:15.856098	\N
290	27	Drools Optimum Performance Adult Dry Dog Food, Chicken Flavor, 10kg	This is a generic description for Drools Optimum Performance Adult Dry Dog Food, Chicken Flavor, 10kg.	230197	24	public/uploads/images/Drools_Optimum_Performance_Adult_Dry_Dog_Food__Chicken_Flavor__10kg.jpg	2025-11-01 17:08:15.913362	2025-11-01 17:08:15.913362	\N
291	30	Drools Adult(+1 year) Dry Cat Food, Ocean Fish, 3 kg + 1.2 kg Free	This is a generic description for Drools Adult(+1 year) Dry Cat Food, Ocean Fish, 3 kg + 1.2 kg Free.	142868	24	public/uploads/images/Drools_Adult__1_year__Dry_Cat_Food__Ocean_Fish__3_kg___1_2_kg_Free.jpg	2025-11-01 17:08:15.971737	2025-11-01 17:08:15.971737	\N
292	11	Pedigree Puppy Wet Dog Food, Chicken in Gravy with Vegetables, 15 Pouches (15 x 70g)	This is a generic description for Pedigree Puppy Wet Dog Food, Chicken in Gravy with Vegetables, 15 Pouches (15 x 70g).	5319	23	public/uploads/images/Pedigree_Puppy_Wet_Dog_Food__Chicken_in_Gravy_with_Vegetables__15_Pouches__15_x_70g_.jpg	2025-11-01 17:08:16.028246	2025-11-01 17:08:16.028246	\N
293	8	Purepet Clumping Lavender Fragrance Cat Litter (For multiple cats), 5kg	This is a generic description for Purepet Clumping Lavender Fragrance Cat Litter (For multiple cats), 5kg.	52547	40	public/uploads/images/Purepet_Clumping_Lavender_Fragrance_Cat_Litter__For_multiple_cats___5kg.jpg	2025-11-01 17:08:16.082052	2025-11-01 17:08:16.082052	\N
294	1	Purepet Chicken & Vegetable Adult Dry Dog Food, 20kg	This is a generic description for Purepet Chicken & Vegetable Adult Dry Dog Food, 20kg.	378301	17	public/uploads/images/Purepet_Chicken___Vegetable_Adult_Dry_Dog_Food__20kg.jpg	2025-11-01 17:08:16.134648	2025-11-01 17:08:16.134648	\N
295	19	Drools Adult Wet Dog Food, Real Chicken and Chicken Liver Chunks in Gravy, 24 Pouches (24 x 150g)	This is a generic description for Drools Adult Wet Dog Food, Real Chicken and Chicken Liver Chunks in Gravy, 24 Pouches (24 x 150g).	133518	44	public/uploads/images/Drools_Adult_Wet_Dog_Food__Real_Chicken_and_Chicken_Liver_Chunks_in_Gravy__24_Pouches__24_x_150g_.jpg	2025-11-01 17:08:16.195949	2025-11-01 17:08:16.195949	\N
296	25	Whiskas Adult Dry Cat Food (1+ Years), Ocean Fish Flavour, 3kg Pack	This is a generic description for Whiskas Adult Dry Cat Food (1+ Years), Ocean Fish Flavour, 3kg Pack.	168487	16	public/uploads/images/Whiskas_Adult_Dry_Cat_Food__1__Years___Ocean_Fish_Flavour__3kg_Pack.jpg	2025-11-01 17:08:16.252594	2025-11-01 17:08:16.252594	\N
297	3	Whiskas Kitten Dry Cat Food (2-12 Months), Ocean Fish with Milk Flavour, 3kg Pack	This is a generic description for Whiskas Kitten Dry Cat Food (2-12 Months), Ocean Fish with Milk Flavour, 3kg Pack.	187561	16	public/uploads/images/Whiskas_Kitten_Dry_Cat_Food__2_12_Months___Ocean_Fish_with_Milk_Flavour__3kg_Pack.jpg	2025-11-01 17:08:16.307617	2025-11-01 17:08:16.307617	\N
298	28	Pet Pattern Advance Cat Litter 10 KGS Litter 99.99% Dust Free	This is a generic description for Pet Pattern Advance Cat Litter 10 KGS Litter 99.99% Dust Free.	124542	6	public/uploads/images/Pet_Pattern_Advance_Cat_Litter_10_KGS_Litter_99_99__Dust_Free.jpg	2025-11-01 17:08:16.361843	2025-11-01 17:08:16.361843	\N
299	11	Whiskas Adult Wet Cat Food (1+Years), Salmon in Gravy Flavour, 12 Pouches (12 x 85g)	This is a generic description for Whiskas Adult Wet Cat Food (1+Years), Salmon in Gravy Flavour, 12 Pouches (12 x 85g).	80784	11	public/uploads/images/Whiskas_Adult_Wet_Cat_Food__1_Years___Salmon_in_Gravy_Flavour__12_Pouches__12_x_85g_.jpg	2025-11-01 17:08:16.417921	2025-11-01 17:08:16.417921	\N
300	11	Whiskas Kitten Wet Cat Food (2-12 Months), Tuna in Jelly Flavour, 12 Pouches (12 x 85g)	This is a generic description for Whiskas Kitten Wet Cat Food (2-12 Months), Tuna in Jelly Flavour, 12 Pouches (12 x 85g).	80784	5	public/uploads/images/Whiskas_Kitten_Wet_Cat_Food__2_12_Months___Tuna_in_Jelly_Flavour__12_Pouches__12_x_85g_.jpg	2025-11-01 17:08:16.472926	2025-11-01 17:08:16.472926	\N
301	8	LookMark Men's Poly Cotton Digital Printed Stitched Half Sleeve Shirt	This is a generic description for LookMark Men's Poly Cotton Digital Printed Stitched Half Sleeve Shirt.	67133	34	public/uploads/images/LookMark_Men_s_Poly_Cotton_Digital_Printed_Stitched_Half_Sleeve_Shirt.jpg	2025-11-01 17:08:16.527703	2025-11-01 17:08:16.527703	\N
302	21	Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt	This is a generic description for Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt.	74426	43	public/uploads/images/Lyriq_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt.jpg	2025-11-01 17:08:16.580339	2025-11-01 17:08:16.580339	\N
303	26	Allen Solly Men's Slim Fit Shirt	This is a generic description for Allen Solly Men's Slim Fit Shirt.	141933	25	public/uploads/images/Allen_Solly_Men_s_Slim_Fit_Shirt.jpg	2025-11-01 17:08:16.635037	2025-11-01 17:08:16.635037	\N
304	2	Dennis Lingo Men's Solid Slim Fit Cotton Casual Shirt with Spread Collar & Full Sleeves	This is a generic description for Dennis Lingo Men's Solid Slim Fit Cotton Casual Shirt with Spread Collar & Full Sleeves.	107525	29	public/uploads/images/Dennis_Lingo_Men_s_Solid_Slim_Fit_Cotton_Casual_Shirt_with_Spread_Collar___Full_Sleeves.jpg	2025-11-01 17:08:16.687256	2025-11-01 17:08:16.687256	\N
305	10	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Shed Floral)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Shed Floral).	65263	22	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Shed_Floral_.jpg	2025-11-01 17:08:16.745624	2025-11-01 17:08:16.745624	\N
306	7	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Patta)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Patta).	65263	36	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Patta_.jpg	2025-11-01 17:08:16.799015	2025-11-01 17:08:16.799015	\N
307	28	Dennis Lingo Men's Solid Slim Fit Casual Shirt	This is a generic description for Dennis Lingo Men's Solid Slim Fit Casual Shirt.	107525	38	public/uploads/images/Dennis_Lingo_Men_s_Solid_Slim_Fit_Casual_Shirt.jpg	2025-11-01 17:08:16.855918	2025-11-01 17:08:16.855918	\N
308	27	Dennis Lingo Men's Checkered Slim Fit Cotton Casual Shirt	This is a generic description for Dennis Lingo Men's Checkered Slim Fit Cotton Casual Shirt.	114070	30	public/uploads/images/Dennis_Lingo_Men_s_Checkered_Slim_Fit_Cotton_Casual_Shirt.jpg	2025-11-01 17:08:16.906286	2025-11-01 17:08:16.906286	\N
309	17	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Karrey)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Karrey).	65263	44	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Karrey_.jpg	2025-11-01 17:08:16.961389	2025-11-01 17:08:16.961389	\N
310	24	Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Mistry)	This is a generic description for Lymio Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt (Mistry).	65263	20	public/uploads/images/Lymio_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt__Mistry_.jpg	2025-11-01 17:08:17.038048	2025-11-01 17:08:17.038048	\N
311	30	GUSTAVE Men's Shirt Stays Adjustable Elastic Shirt Garters with Locking Non-Slip Clips	This is a generic description for GUSTAVE Men's Shirt Stays Adjustable Elastic Shirt Garters with Locking Non-Slip Clips.	119119	32	public/uploads/images/GUSTAVE_Men_s_Shirt_Stays_Adjustable_Elastic_Shirt_Garters_with_Locking_Non_Slip_Clips.jpg	2025-11-01 17:08:17.096725	2025-11-01 17:08:17.096725	\N
312	19	Amazon Brand - Inkast Denim Co. Men Casual Shirt	This is a generic description for Amazon Brand - Inkast Denim Co. Men Casual Shirt.	129030	5	public/uploads/images/Amazon_Brand___Inkast_Denim_Co__Men_Casual_Shirt.jpg	2025-11-01 17:08:17.150376	2025-11-01 17:08:17.150376	\N
313	25	Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt	This is a generic description for Lyriq Casual Shirt for Men|| Shirt for Men|| Men Stylish Shirt || Men Printed Shirt.	74426	37	public/uploads/images/Lyriq_Casual_Shirt_for_Men___Shirt_for_Men___Men_Stylish_Shirt____Men_Printed_Shirt.jpg	2025-11-01 17:08:17.207512	2025-11-01 17:08:17.207512	\N
314	11	Dennis Lingo Men's Cotton Buffalo Check Slim Fit Casual Shirt with Pocket, Full Sleeve Shirt for Formal & Casual Wear	This is a generic description for Dennis Lingo Men's Cotton Buffalo Check Slim Fit Casual Shirt with Pocket, Full Sleeve Shirt for Formal & Casual Wear.	116875	26	public/uploads/images/Dennis_Lingo_Men_s_Cotton_Buffalo_Check_Slim_Fit_Casual_Shirt_with_Pocket__Full_Sleeve_Shirt_for_Formal___Casual_Wear.jpg	2025-11-01 17:08:17.261877	2025-11-01 17:08:17.261877	\N
315	17	Diverse Men's Regular Fit Formal Shirt	This is a generic description for Diverse Men's Regular Fit Formal Shirt.	79288	16	public/uploads/images/Diverse_Men_s_Regular_Fit_Formal_Shirt.jpg	2025-11-01 17:08:17.315777	2025-11-01 17:08:17.315777	\N
316	26	U-TURN Men's Cotton Solid Formal/Semi Formal Shirt	This is a generic description for U-TURN Men's Cotton Solid Formal/Semi Formal Shirt.	70686	18	public/uploads/images/U_TURN_Men_s_Cotton_Solid_Formal_Semi_Formal_Shirt.jpg	2025-11-01 17:08:17.369013	2025-11-01 17:08:17.369013	\N
317	3	Dennis Lingo Men's Shirt	This is a generic description for Dennis Lingo Men's Shirt.	93313	35	public/uploads/images/Dennis_Lingo_Men_s_Shirt.jpg	2025-11-01 17:08:17.421258	2025-11-01 17:08:17.421258	\N
318	5	UNIBLISS Men's Casual Shirt Printed Rayon Halfsleeve	This is a generic description for UNIBLISS Men's Casual Shirt Printed Rayon Halfsleeve.	83963	13	public/uploads/images/UNIBLISS_Men_s_Casual_Shirt_Printed_Rayon_Halfsleeve.jpg	2025-11-01 17:08:17.474788	2025-11-01 17:08:17.474788	\N
319	27	Miraan Men's Long Sleeve Casual Denim Shirt (SIGDENIM)	This is a generic description for Miraan Men's Long Sleeve Casual Denim Shirt (SIGDENIM).	106403	17	public/uploads/images/Miraan_Men_s_Long_Sleeve_Casual_Denim_Shirt__SIGDENIM_.jpg	2025-11-01 17:08:17.544818	2025-11-01 17:08:17.544818	\N
320	23	Dennis Lingo Men Casual Shirts	This is a generic description for Dennis Lingo Men Casual Shirts.	93313	6	public/uploads/images/Dennis_Lingo_Men_Casual_Shirts.jpg	2025-11-01 17:08:17.601037	2025-11-01 17:08:17.601037	\N
321	25	BATA Women's Kafi Slipper	This is a generic description for BATA Women's Kafi Slipper.	60401	31	public/uploads/images/BATA_Women_s_Kafi_Slipper.jpg	2025-11-01 17:08:17.662688	2025-11-01 17:08:17.662688	\N
322	28	DOCTOR EXTRA SOFT Doctor Ortho Slippers for Women.	This is a generic description for DOCTOR EXTRA SOFT Doctor Ortho Slippers for Women..	74613	11	public/uploads/images/DOCTOR_EXTRA_SOFT_Doctor_Ortho_Slippers_for_Women_.jpg	2025-11-01 17:08:17.715776	2025-11-01 17:08:17.715776	\N
323	24	BATA womens Ortho Comfit Ladies Flip-Flops	This is a generic description for BATA womens Ortho Comfit Ladies Flip-Flops.	32912	11	public/uploads/images/BATA_womens_Ortho_Comfit_Ladies_Flip_Flops.jpg	2025-11-01 17:08:17.770508	2025-11-01 17:08:17.770508	\N
325	9	ASIAN Women's Trendy-21 Casual Sneaker Colour Changing Shoes with Extra Cushion Lightwight Lace-Up Shoes for Women's & Girl's	This is a generic description for ASIAN Women's Trendy-21 Casual Sneaker Colour Changing Shoes with Extra Cushion Lightwight Lace-Up Shoes for Women's & Girl's.	130713	23	public/uploads/images/ASIAN_Women_s_Trendy_21_Casual_Sneaker_Colour_Changing_Shoes_with_Extra_Cushion_Lightwight_Lace_Up_Shoes_for_Women_s___Girl_s.jpg	2025-11-01 17:08:17.876752	2025-11-01 17:08:17.876752	\N
326	4	BATA womens Ortho Lds Slipper	This is a generic description for BATA womens Ortho Lds Slipper.	60401	21	public/uploads/images/BATA_womens_Ortho_Lds_Slipper.jpg	2025-11-01 17:08:17.928595	2025-11-01 17:08:17.928595	\N
327	21	Daily Use Slippers For Women/Bathroom Slippers/Home Slippers/All day wear FL-427	This is a generic description for Daily Use Slippers For Women/Bathroom Slippers/Home Slippers/All day wear FL-427.	60775	31	public/uploads/images/Daily_Use_Slippers_For_Women_Bathroom_Slippers_Home_Slippers_All_day_wear_FL_427.jpg	2025-11-01 17:08:17.981228	2025-11-01 17:08:17.981228	\N
328	13	Sichumaria Anti-Wrinkle Shoes Flod Protectors Toe Box Defloder Shoes Flod Guards for Sneaker and Casual Shoes Soft Materia...	This is a generic description for Sichumaria Anti-Wrinkle Shoes Flod Protectors Toe Box Defloder Shoes Flod Guards for Sneaker and Casual Shoes Soft Materia....	44506	38	public/uploads/images/Sichumaria_Anti_Wrinkle_Shoes_Flod_Protectors_Toe_Box_Defloder_Shoes_Flod_Guards_for_Sneaker_and_Casual_Shoes_Soft_Materia___.jpg	2025-11-01 17:08:18.035363	2025-11-01 17:08:18.035363	\N
329	8	BATA Women's Vintage Th Flip Flop	This is a generic description for BATA Women's Vintage Th Flip Flop.	54978	6	public/uploads/images/BATA_Women_s_Vintage_Th_Flip_Flop.jpg	2025-11-01 17:08:18.091395	2025-11-01 17:08:18.091395	\N
330	10	FLITE Women's Fl0366l Slippers	This is a generic description for FLITE Women's Fl0366l Slippers.	44693	19	public/uploads/images/FLITE_Women_s_Fl0366l_Slippers.jpg	2025-11-01 17:08:18.142196	2025-11-01 17:08:18.142196	\N
331	16	Sparx Womens Sx0167l Running Shoes	This is a generic description for Sparx Womens Sx0167l Running Shoes.	175780	40	public/uploads/images/Sparx_Womens_Sx0167l_Running_Shoes.jpg	2025-11-01 17:08:18.193569	2025-11-01 17:08:18.193569	\N
332	16	Red Tape Women's Walking Shoes	This is a generic description for Red Tape Women's Walking Shoes.	227205	45	public/uploads/images/Red_Tape_Women_s_Walking_Shoes.jpg	2025-11-01 17:08:18.24458	2025-11-01 17:08:18.24458	\N
333	17	Campus Women's Sd-062 Outdoor Sandals	This is a generic description for Campus Women's Sd-062 Outdoor Sandals.	78727	23	public/uploads/images/Campus_Women_s_Sd_062_Outdoor_Sandals.jpg	2025-11-01 17:08:18.301759	2025-11-01 17:08:18.301759	\N
334	9	FLITE womens Fl0291l Flip-Flop	This is a generic description for FLITE womens Fl0291l Flip-Flop.	54978	30	public/uploads/images/FLITE_womens_Fl0291l_Flip_Flop.jpg	2025-11-01 17:08:18.353171	2025-11-01 17:08:18.353171	\N
335	27	BATA Womens Felice Espadrilles	This is a generic description for BATA Womens Felice Espadrilles.	90695	19	public/uploads/images/BATA_Womens_Felice_Espadrilles.jpg	2025-11-01 17:08:18.4056	2025-11-01 17:08:18.4056	\N
336	7	Duosoft House Slipper for Women's Care Dr Orthopaedic Super Comfort Fitting Flat Cushion Chappal Flip-Flop for Ladies and ...	This is a generic description for Duosoft House Slipper for Women's Care Dr Orthopaedic Super Comfort Fitting Flat Cushion Chappal Flip-Flop for Ladies and ....	49555	5	public/uploads/images/Duosoft_House_Slipper_for_Women_s_Care_Dr_Orthopaedic_Super_Comfort_Fitting_Flat_Cushion_Chappal_Flip_Flop_for_Ladies_and____.jpg	2025-11-01 17:08:18.463588	2025-11-01 17:08:18.463588	\N
337	15	Campus Women's Cristy Running Shoes	This is a generic description for Campus Women's Cristy Running Shoes.	108273	40	public/uploads/images/Campus_Women_s_Cristy_Running_Shoes.jpg	2025-11-01 17:08:18.515963	2025-11-01 17:08:18.515963	\N
338	17	DOCTOR EXTRA SOFT Flexible Memory Foam Women's Shoes for Walking Gym Training,Casual, Sports,Slip-On,Lightweight Lace up A...	This is a generic description for DOCTOR EXTRA SOFT Flexible Memory Foam Women's Shoes for Walking Gym Training,Casual, Sports,Slip-On,Lightweight Lace up A....	112013	33	public/uploads/images/DOCTOR_EXTRA_SOFT_Flexible_Memory_Foam_Women_s_Shoes_for_Walking_Gym_Training_Casual__Sports_Slip_On_Lightweight_Lace_up_A___.jpg	2025-11-01 17:08:18.568116	2025-11-01 17:08:18.568116	\N
339	20	FLITE Women Flip-Flops	This is a generic description for FLITE Women Flip-Flops.	54043	7	public/uploads/images/FLITE_Women_Flip_Flops.jpg	2025-11-01 17:08:18.621321	2025-11-01 17:08:18.621321	\N
340	8	TRASE Women's Fashion Sandals | Light weight, Comfortable & Trendy Flatform Sandals for Girls | Soft Footbed | Casual and ...	This is a generic description for TRASE Women's Fashion Sandals | Light weight, Comfortable & Trendy Flatform Sandals for Girls | Soft Footbed | Casual and ....	93313	25	public/uploads/images/TRASE_Women_s_Fashion_Sandals___Light_weight__Comfortable___Trendy_Flatform_Sandals_for_Girls___Soft_Footbed___Casual_and____.jpg	2025-11-01 17:08:18.671627	2025-11-01 17:08:18.671627	\N
341	25	Campus Men's Maxico Running Shoes	This is a generic description for Campus Men's Maxico Running Shoes.	126225	42	public/uploads/images/Campus_Men_s_Maxico_Running_Shoes.jpg	2025-11-01 17:08:18.724447	2025-11-01 17:08:18.724447	\N
342	12	Sparx Men's Running Shoes	This is a generic description for Sparx Men's Running Shoes.	238238	47	public/uploads/images/Sparx_Men_s_Running_Shoes.jpg	2025-11-01 17:08:18.782291	2025-11-01 17:08:18.782291	\N
343	15	Sparx Mens Sx0500g Running Shoe	This is a generic description for Sparx Mens Sx0500g Running Shoe.	143803	12	public/uploads/images/Sparx_Mens_Sx0500g_Running_Shoe.jpg	2025-11-01 17:08:18.841388	2025-11-01 17:08:18.841388	\N
344	8	Van Heusen Athleisure Men Regular Fit Joggers - Cotton Rich - Smart Tech, Easy Stain Release, Anti Stat, Ultra Soft, Quick...	This is a generic description for Van Heusen Athleisure Men Regular Fit Joggers - Cotton Rich - Smart Tech, Easy Stain Release, Anti Stat, Ultra Soft, Quick....	169983	37	public/uploads/images/Van_Heusen_Athleisure_Men_Regular_Fit_Joggers___Cotton_Rich___Smart_Tech__Easy_Stain_Release__Anti_Stat__Ultra_Soft__Quick___.jpg	2025-11-01 17:08:18.894222	2025-11-01 17:08:18.894222	\N
345	23	Bourge Men's Loire-z126 Running Shoes	This is a generic description for Bourge Men's Loire-z126 Running Shoes.	92191	22	public/uploads/images/Bourge_Men_s_Loire_z126_Running_Shoes.jpg	2025-11-01 17:08:18.948138	2025-11-01 17:08:18.948138	\N
346	3	Giordano Sport Shoes for Men	This is a generic description for Giordano Sport Shoes for Men.	373813	33	public/uploads/images/Giordano_Sport_Shoes_for_Men.jpg	2025-11-01 17:08:19.002748	2025-11-01 17:08:19.002748	\N
347	5	U.S. POLO ASSN. Men's Regular fit T-Shirt	This is a generic description for U.S. POLO ASSN. Men's Regular fit T-Shirt.	93313	41	public/uploads/images/U_S__POLO_ASSN__Men_s_Regular_fit_T_Shirt.jpg	2025-11-01 17:08:19.055031	2025-11-01 17:08:19.055031	\N
348	26	Merrell Men's Moab 2 Vent Low Rise Hiking Boots Grey (Castle Rock) 6.5 UK	This is a generic description for Merrell Men's Moab 2 Vent Low Rise Hiking Boots Grey (Castle Rock) 6.5 UK.	5717	39	public/uploads/images/Merrell_Men_s_Moab_2_Vent_Low_Rise_Hiking_Boots_Grey__Castle_Rock__6_5_UK.jpg	2025-11-01 17:08:19.108876	2025-11-01 17:08:19.108876	\N
349	30	Bourge Mens Loire-z1 Running Shoes	This is a generic description for Bourge Mens Loire-z1 Running Shoes.	130713	19	public/uploads/images/Bourge_Mens_Loire_z1_Running_Shoes.jpg	2025-11-01 17:08:19.162761	2025-11-01 17:08:19.162761	\N
350	13	Bourge Mens Vega-z5 Running Shoes	This is a generic description for Bourge Mens Vega-z5 Running Shoes.	123233	50	public/uploads/images/Bourge_Mens_Vega_z5_Running_Shoes.jpg	2025-11-01 17:08:19.215315	2025-11-01 17:08:19.215315	\N
351	11	Nivia HY-Court 2.0 Badminton Shoe for Mens | Rubber Sole Shoes with Upper Mesh for Sports, Badminton, Volleyball, Squash, ...	This is a generic description for Nivia HY-Court 2.0 Badminton Shoe for Mens | Rubber Sole Shoes with Upper Mesh for Sports, Badminton, Volleyball, Squash, ....	292094	43	public/uploads/images/Nivia_HY_Court_2_0_Badminton_Shoe_for_Mens___Rubber_Sole_Shoes_with_Upper_Mesh_for_Sports__Badminton__Volleyball__Squash_____.jpg	2025-11-01 17:08:19.269543	2025-11-01 17:08:19.269543	\N
352	2	Woodland Mens G 40777cma Sneaker	This is a generic description for Woodland Mens G 40777cma Sneaker.	400554	9	public/uploads/images/Woodland_Mens_G_40777cma_Sneaker.jpg	2025-11-01 17:08:19.329347	2025-11-01 17:08:19.329347	\N
353	18	Adidas Mens Throb M Running Shoes	This is a generic description for Adidas Mens Throb M Running Shoes.	302753	45	public/uploads/images/Adidas_Mens_Throb_M_Running_Shoes.jpg	2025-11-01 17:08:20.411537	2025-11-01 17:08:20.411537	\N
354	11	Power Men's Gallop Running Shoes	This is a generic description for Power Men's Gallop Running Shoes.	143242	19	public/uploads/images/Power_Men_s_Gallop_Running_Shoes.jpg	2025-11-01 17:08:20.465917	2025-11-01 17:08:20.465917	\N
355	5	Lotto Mens Vertigo Running Shoes	This is a generic description for Lotto Mens Vertigo Running Shoes.	155771	19	public/uploads/images/Lotto_Mens_Vertigo_Running_Shoes.jpg	2025-11-01 17:08:20.524387	2025-11-01 17:08:20.524387	\N
356	16	Nike Men's Air Max Infuriate 2 Mid Premium	This is a generic description for Nike Men's Air Max Infuriate 2 Mid Premium.	5648	44	public/uploads/images/Nike_Men_s_Air_Max_Infuriate_2_Mid_Premium.jpg	2025-11-01 17:08:20.577386	2025-11-01 17:08:20.577386	\N
357	30	Jockey 2714 Men's Super Combed Cotton Rich Solid Round Neck Half Sleeve T-Shirt	This is a generic description for Jockey 2714 Men's Super Combed Cotton Rich Solid Round Neck Half Sleeve T-Shirt.	102663	25	public/uploads/images/Jockey_2714_Men_s_Super_Combed_Cotton_Rich_Solid_Round_Neck_Half_Sleeve_T_Shirt.jpg	2025-11-01 17:08:20.629365	2025-11-01 17:08:20.629365	\N
358	10	Campus Men's Running Shoes	This is a generic description for Campus Men's Running Shoes.	230758	47	public/uploads/images/Campus_Men_s_Running_Shoes.jpg	2025-11-01 17:08:20.685912	2025-11-01 17:08:20.685912	\N
359	30	Nivia Flash Shoe Badminton Shoes for Mens | Rubber Sole with PVC Synthetic Leather Upper and mesh for Sports, Badminton, V...	This is a generic description for Nivia Flash Shoe Badminton Shoes for Mens | Rubber Sole with PVC Synthetic Leather Upper and mesh for Sports, Badminton, V....	6877	23	public/uploads/images/Nivia_Flash_Shoe_Badminton_Shoes_for_Mens___Rubber_Sole_with_PVC_Synthetic_Leather_Upper_and_mesh_for_Sports__Badminton__V___.jpg	2025-11-01 17:08:20.755894	2025-11-01 17:08:20.755894	\N
360	27	Jockey Men's Cotton Sport Shorts	This is a generic description for Jockey Men's Cotton Sport Shorts.	145486	20	public/uploads/images/Jockey_Men_s_Cotton_Sport_Shorts.jpg	2025-11-01 17:08:20.815771	2025-11-01 17:08:20.815771	\N
361	13	iFFALCON 108 cm (43 inches) 4K Ultra HD Smart LED Google TV iFF43U62 (Black)	This is a generic description for iFFALCON 108 cm (43 inches) 4K Ultra HD Smart LED Google TV iFF43U62 (Black).	3926813	28	public/uploads/images/iFFALCON_108_cm__43_inches__4K_Ultra_HD_Smart_LED_Google_TV_iFF43U62__Black_.jpg	2025-11-01 17:08:25.365483	2025-11-01 17:08:25.365483	\N
362	7	Kodak 80 cm (32 inches) HD Ready Certified Android LED TV 32HDX7XPRO (Black)	This is a generic description for Kodak 80 cm (32 inches) HD Ready Certified Android LED TV 32HDX7XPRO (Black).	1776313	8	public/uploads/images/Kodak_80_cm__32_inches__HD_Ready_Certified_Android_LED_TV_32HDX7XPRO__Black_.jpg	2025-11-01 17:08:25.440465	2025-11-01 17:08:25.440465	\N
363	20	VW 80 cm (32 inches) Linux Series Frameless HD Ready Smart LED TV VW32C2 (Black)	This is a generic description for VW 80 cm (32 inches) Linux Series Frameless HD Ready Smart LED TV VW32C2 (Black).	1495813	37	public/uploads/images/VW_80_cm__32_inches__Linux_Series_Frameless_HD_Ready_Smart_LED_TV_VW32C2__Black_.jpg	2025-11-01 17:08:25.512931	2025-11-01 17:08:25.512931	\N
364	3	MI 108 cm (43 inches) 5X Series 4K Ultra HD LED Smart Android TV L43M6-ES (Grey)	This is a generic description for MI 108 cm (43 inches) 5X Series 4K Ultra HD LED Smart Android TV L43M6-ES (Grey).	5778113	43	public/uploads/images/MI_108_cm__43_inches__5X_Series_4K_Ultra_HD_LED_Smart_Android_TV_L43M6_ES__Grey_.jpg	2025-11-01 17:08:25.621184	2025-11-01 17:08:25.621184	\N
365	3	OnePlus 138.7 cm (55 inches) U Series 4K LED Smart Android TV 55U1S (Black)	This is a generic description for OnePlus 138.7 cm (55 inches) U Series 4K LED Smart Android TV 55U1S (Black).	7629413	14	public/uploads/images/OnePlus_138_7_cm__55_inches__U_Series_4K_LED_Smart_Android_TV_55U1S__Black_.jpg	2025-11-01 17:08:25.72715	2025-11-01 17:08:25.72715	\N
366	11	realme Smart Tv Stick 4K	This is a generic description for realme Smart Tv Stick 4K.	573529	9	public/uploads/images/realme_Smart_Tv_Stick_4K.jpg	2025-11-01 17:08:25.794336	2025-11-01 17:08:25.794336	\N
367	30	Samsung 32-Inch(80.13Cm) LED 1920 x 1080 Pixels, M5 FHD Smart Monitor, Speakers, Remote, 1 Billion Color, Smart TV apps, T...	This is a generic description for Samsung 32-Inch(80.13Cm) LED 1920 x 1080 Pixels, M5 FHD Smart Monitor, Speakers, Remote, 1 Billion Color, Smart TV apps, T....	3852013	45	public/uploads/images/Samsung_32_Inch_80_13Cm__LED_1920_x_1080_Pixels__M5_FHD_Smart_Monitor__Speakers__Remote__1_Billion_Color__Smart_TV_apps__T___.jpg	2025-11-01 17:08:25.872993	2025-11-01 17:08:25.872993	\N
368	30	TCL 80.04 cm (32 inches) Bezel-Less S Series HD Ready Smart Android LED TV 32S5400A (Black)	This is a generic description for TCL 80.04 cm (32 inches) Bezel-Less S Series HD Ready Smart Android LED TV 32S5400A (Black).	2522630	15	public/uploads/images/TCL_80_04_cm__32_inches__Bezel_Less_S_Series_HD_Ready_Smart_Android_LED_TV_32S5400A__Black_.jpg	2025-11-01 17:08:26.003528	2025-11-01 17:08:26.003528	\N
369	18	Hisense 108 cm (43 inches) Bezelless Series 4K Ultra HD Smart LED Google TV 43A6H (Black)	This is a generic description for Hisense 108 cm (43 inches) Bezelless Series 4K Ultra HD Smart LED Google TV 43A6H (Black).	5234130	28	public/uploads/images/Hisense_108_cm__43_inches__Bezelless_Series_4K_Ultra_HD_Smart_LED_Google_TV_43A6H__Black_.jpg	2025-11-01 17:08:26.076397	2025-11-01 17:08:26.076397	\N
370	7	Hisense 139 cm (55 inches) Tornado 2.0 Series 4K Ultra HD Smart LED Google TV 55A7H (Silver)	This is a generic description for Hisense 139 cm (55 inches) Tornado 2.0 Series 4K Ultra HD Smart LED Google TV 55A7H (Silver).	7666813	32	public/uploads/images/Hisense_139_cm__55_inches__Tornado_2_0_Series_4K_Ultra_HD_Smart_LED_Google_TV_55A7H__Silver_.jpg	2025-11-01 17:08:26.145446	2025-11-01 17:08:26.145446	\N
371	24	Toshiba 108 cm (43 inches) V Series Full HD Smart Android LED TV 43V35KP (Silver)	This is a generic description for Toshiba 108 cm (43 inches) V Series Full HD Smart Android LED TV 43V35KP (Silver).	4113813	50	public/uploads/images/Toshiba_108_cm__43_inches__V_Series_Full_HD_Smart_Android_LED_TV_43V35KP__Silver_.jpg	2025-11-01 17:08:26.223271	2025-11-01 17:08:26.223271	\N
372	13	Onida 80 cm (32 inches) HD Ready Smart LED Fire TV 32HIF3 (Black)	This is a generic description for Onida 80 cm (32 inches) HD Ready Smart LED Fire TV 32HIF3 (Black).	2148630	48	public/uploads/images/Onida_80_cm__32_inches__HD_Ready_Smart_LED_Fire_TV_32HIF3__Black_.jpg	2025-11-01 17:08:26.291672	2025-11-01 17:08:26.291672	\N
373	27	Kodak 80 cm (32 inches) HD Ready Certified Android Smart LED TV 32HDX7XPROBL (Black)	This is a generic description for Kodak 80 cm (32 inches) HD Ready Certified Android Smart LED TV 32HDX7XPROBL (Black).	1776313	45	public/uploads/images/Kodak_80_cm__32_inches__HD_Ready_Certified_Android_Smart_LED_TV_32HDX7XPROBL__Black_.jpg	2025-11-01 17:08:26.426662	2025-11-01 17:08:26.426662	\N
374	22	VW 60 cm (24 inches) HD Ready Smart LED TV VW24S (Black) (2021 Model)	This is a generic description for VW 60 cm (24 inches) HD Ready Smart LED TV VW24S (Black) (2021 Model).	1271413	30	public/uploads/images/VW_60_cm__24_inches__HD_Ready_Smart_LED_TV_VW24S__Black___2021_Model_.jpg	2025-11-01 17:08:26.592399	2025-11-01 17:08:26.592399	\N
375	10	Redmi 139 cm (55 inches) 4K Ultra HD Android Smart LED TV X55 | L55M6-RA (Black)	This is a generic description for Redmi 139 cm (55 inches) 4K Ultra HD Android Smart LED TV X55 | L55M6-RA (Black).	7478130	42	public/uploads/images/Redmi_139_cm__55_inches__4K_Ultra_HD_Android_Smart_LED_TV_X55___L55M6_RA__Black_.jpg	2025-11-01 17:08:26.6948	2025-11-01 17:08:26.6948	\N
376	2	Hisense 139 cm (55 inches) 4K Ultra HD Smart IPS QLED TV 55U7H (Black)	This is a generic description for Hisense 139 cm (55 inches) 4K Ultra HD Smart IPS QLED TV 55U7H (Black).	8414813	23	public/uploads/images/Hisense_139_cm__55_inches__4K_Ultra_HD_Smart_IPS_QLED_TV_55U7H__Black_.jpg	2025-11-01 17:08:26.786091	2025-11-01 17:08:26.786091	\N
377	19	Acer 80 cm (32 inches) N Series HD Ready TV AR32NSV53HD (Black)	This is a generic description for Acer 80 cm (32 inches) N Series HD Ready TV AR32NSV53HD (Black).	1682813	20	public/uploads/images/Acer_80_cm__32_inches__N_Series_HD_Ready_TV_AR32NSV53HD__Black_.jpg	2025-11-01 17:08:26.877939	2025-11-01 17:08:26.877939	\N
378	10	Onida 108 cm (43 inches) Full HD Smart LED Fire TV 43FIF3 (Black)	This is a generic description for Onida 108 cm (43 inches) Full HD Smart LED Fire TV 43FIF3 (Black).	3738130	32	public/uploads/images/Onida_108_cm__43_inches__Full_HD_Smart_LED_Fire_TV_43FIF3__Black_.jpg	2025-11-01 17:08:26.957869	2025-11-01 17:08:26.957869	\N
379	29	Samsung 27-inch(68.58cm) M5 FHD Smart Monitor, Speakers, Remote, 1 Billion Color, Smart TV apps, TV Plus, Office 365, Appl...	This is a generic description for Samsung 27-inch(68.58cm) M5 FHD Smart Monitor, Speakers, Remote, 1 Billion Color, Smart TV apps, TV Plus, Office 365, Appl....	3403213	20	public/uploads/images/Samsung_27_inch_68_58cm__M5_FHD_Smart_Monitor__Speakers__Remote__1_Billion_Color__Smart_TV_apps__TV_Plus__Office_365__Appl___.jpg	2025-11-01 17:08:27.032034	2025-11-01 17:08:27.032034	\N
380	26	LG 139 cm (55 inches) 4K Ultra HD Smart LED TV 55UQ7500PSF (Ceramic Black)	This is a generic description for LG 139 cm (55 inches) 4K Ultra HD Smart LED TV 55UQ7500PSF (Ceramic Black).	8600130	42	public/uploads/images/LG_139_cm__55_inches__4K_Ultra_HD_Smart_LED_TV_55UQ7500PSF__Ceramic_Black_.jpg	2025-11-01 17:08:27.107551	2025-11-01 17:08:27.107551	\N
381	26	DURACELL 36 Watts Fast Wall Charger Adapter, Type C Power Delivery & QC 3.0 USB Charger Fast Charging Compatible with iPho...	This is a generic description for DURACELL 36 Watts Fast Wall Charger Adapter, Type C Power Delivery & QC 3.0 USB Charger Fast Charging Compatible with iPho....	299013	26	public/uploads/images/DURACELL_36_Watts_Fast_Wall_Charger_Adapter__Type_C_Power_Delivery___QC_3_0_USB_Charger_Fast_Charging_Compatible_with_iPho___.jpg	2025-11-01 17:08:27.162747	2025-11-01 17:08:27.162747	\N
382	20	DearJoy Big Fibre Filled Baby Pillow and Stuffed Animal Elephant Soft Toy of Plush Hugging Pillow Material for Kids Boy/Gi...	This is a generic description for DearJoy Big Fibre Filled Baby Pillow and Stuffed Animal Elephant Soft Toy of Plush Hugging Pillow Material for Kids Boy/Gi....	109395	48	public/uploads/images/DearJoy_Big_Fibre_Filled_Baby_Pillow_and_Stuffed_Animal_Elephant_Soft_Toy_of_Plush_Hugging_Pillow_Material_for_Kids_Boy_Gi___.jpg	2025-11-01 17:08:27.222899	2025-11-01 17:08:27.222899	\N
383	22	Centy Toys Plastic Pull Back Auto Rickshaw, Number Of Pieces: 1, Multicolour	This is a generic description for Centy Toys Plastic Pull Back Auto Rickshaw, Number Of Pieces: 1, Multicolour.	27863	11	public/uploads/images/Centy_Toys_Plastic_Pull_Back_Auto_Rickshaw__Number_Of_Pieces__1__Multicolour.jpg	2025-11-01 17:08:27.278293	2025-11-01 17:08:27.278293	\N
384	7	Skillmatics Board Game - Rapid Rumble, Educational and Clever Category Game, Games for Kids, Teens & Adults	This is a generic description for Skillmatics Board Game - Rapid Rumble, Educational and Clever Category Game, Games for Kids, Teens & Adults.	124168	17	public/uploads/images/Skillmatics_Board_Game___Rapid_Rumble__Educational_and_Clever_Category_Game__Games_for_Kids__Teens___Adults.jpg	2025-11-01 17:08:27.359247	2025-11-01 17:08:27.359247	\N
385	3	Harry Potter 1–3 Box Set: A Magical Adventure Begins	This is a generic description for Harry Potter 1–3 Box Set: A Magical Adventure Begins.	121363	11	public/uploads/images/Harry_Potter_1___3_Box_Set__A_Magical_Adventure_Begins.jpg	2025-11-01 17:08:27.43387	2025-11-01 17:08:27.43387	\N
386	27	zest 4 toyz Globe for Kids, Stem Steam Educational World Globe with Magnifying Glass for Kids/Political Globe/Office Glob...	This is a generic description for zest 4 toyz Globe for Kids, Stem Steam Educational World Globe with Magnifying Glass for Kids/Political Globe/Office Glob....	100793	38	public/uploads/images/zest_4_toyz_Globe_for_Kids__Stem_Steam_Educational_World_Globe_with_Magnifying_Glass_for_Kids_Political_Globe_Office_Glob___.jpg	2025-11-01 17:08:27.513226	2025-11-01 17:08:27.513226	\N
387	8	Aashirvaad Nature's Super Foods Organic Arhar/Tur Dal Pouch, 500 g	This is a generic description for Aashirvaad Nature's Super Foods Organic Arhar/Tur Dal Pouch, 500 g.	14025	33	public/uploads/images/Aashirvaad_Nature_s_Super_Foods_Organic_Arhar_Tur_Dal_Pouch__500_g.jpg	2025-11-01 17:08:27.583172	2025-11-01 17:08:27.583172	\N
388	27	Drawing Book A4 Size Approx | Plain Sketch Pad for Kids, Students & Artists | 34 White Blank Unruled Pages | 29.5 x 21 cm...	This is a generic description for Drawing Book A4 Size Approx | Plain Sketch Pad for Kids, Students & Artists | 34 White Blank Unruled Pages | 29.5 x 21 cm....	7872	44	public/uploads/images/Drawing_Book_A4_Size_Approx___Plain_Sketch_Pad_for_Kids__Students___Artists___34_White_Blank_Unruled_Pages___29_5_x_21_cm___.jpg	2025-11-01 17:08:27.644053	2025-11-01 17:08:27.644053	\N
389	2	pTron Volta 12W Fast Charging USB Wall Charger with 1m Micro USB Cable, Made in India, BIS Certified Single Port USB Wall ...	This is a generic description for pTron Volta 12W Fast Charging USB Wall Charger with 1m Micro USB Cable, Made in India, BIS Certified Single Port USB Wall ....	37213	47	public/uploads/images/pTron_Volta_12W_Fast_Charging_USB_Wall_Charger_with_1m_Micro_USB_Cable__Made_in_India__BIS_Certified_Single_Port_USB_Wall____.jpg	2025-11-01 17:08:27.709532	2025-11-01 17:08:27.709532	\N
390	4	Cubelelo QiYi QiDi S 2x2 Stickerless Speedcube Puzzle for Kids & Adults Magic Speedy Stress Buster Brainstorming Puzzle Cu...	This is a generic description for Cubelelo QiYi QiDi S 2x2 Stickerless Speedcube Puzzle for Kids & Adults Magic Speedy Stress Buster Brainstorming Puzzle Cu....	37213	36	public/uploads/images/Cubelelo_QiYi_QiDi_S_2x2_Stickerless_Speedcube_Puzzle_for_Kids___Adults_Magic_Speedy_Stress_Buster_Brainstorming_Puzzle_Cu___.jpg	2025-11-01 17:08:27.76829	2025-11-01 17:08:27.76829	\N
391	26	VGRASSP Handheld Video Game Console, Retro Mini Game with 400 Classic Sup Game TV Compatible for Kids, Rechargeable 8 Bit ...	This is a generic description for VGRASSP Handheld Video Game Console, Retro Mini Game with 400 Classic Sup Game TV Compatible for Kids, Rechargeable 8 Bit ....	121363	30	public/uploads/images/VGRASSP_Handheld_Video_Game_Console__Retro_Mini_Game_with_400_Classic_Sup_Game_TV_Compatible_for_Kids__Rechargeable_8_Bit____.jpg	2025-11-01 17:08:27.825285	2025-11-01 17:08:27.825285	\N
392	29	Funskool Fundough - Mini Fun Pack ,Shaping and Sculpting , 3years + ,6 Pieces Multi-Colour	This is a generic description for Funskool Fundough - Mini Fun Pack ,Shaping and Sculpting , 3years + ,6 Pieces Multi-Colour.	4554	10	public/uploads/images/Funskool_Fundough___Mini_Fun_Pack__Shaping_and_Sculpting___3years____6_Pieces_Multi_Colour.jpg	2025-11-01 17:08:27.884365	2025-11-01 17:08:27.884365	\N
393	4	Cr18 Collection 2 In 1 Baby Horse Rider And Rocker For Kids Age 1-5 Years (Multicolour)	This is a generic description for Cr18 Collection 2 In 1 Baby Horse Rider And Rocker For Kids Age 1-5 Years (Multicolour).	110143	31	public/uploads/images/Cr18_Collection_2_In_1_Baby_Horse_Rider_And_Rocker_For_Kids_Age_1_5_Years__Multicolour_.jpg	2025-11-01 17:08:27.940978	2025-11-01 17:08:27.940978	\N
394	7	Smartivity Telescope STEM DIY Toys for Kids 8 to 14 Years | Measure Hight & Distance | Best Birthday Gifts for Boys & Girl...	This is a generic description for Smartivity Telescope STEM DIY Toys for Kids 8 to 14 Years | Measure Hight & Distance | Best Birthday Gifts for Boys & Girl....	110517	12	public/uploads/images/Smartivity_Telescope_STEM_DIY_Toys_for_Kids_8_to_14_Years___Measure_Hight___Distance___Best_Birthday_Gifts_for_Boys___Girl___.jpg	2025-11-01 17:08:27.999857	2025-11-01 17:08:27.999857	\N
395	15	Cubelelo Drift 3x3 (Mirror Silver) Stickerless Magic Speed Cube for Kids & Adults Speedy Stress Buster Brainstorming Puzzle	This is a generic description for Cubelelo Drift 3x3 (Mirror Silver) Stickerless Magic Speed Cube for Kids & Adults Speedy Stress Buster Brainstorming Puzzle.	65263	42	public/uploads/images/Cubelelo_Drift_3x3__Mirror_Silver__Stickerless_Magic_Speed_Cube_for_Kids___Adults_Speedy_Stress_Buster_Brainstorming_Puzzle.jpg	2025-11-01 17:08:28.061199	2025-11-01 17:08:28.061199	\N
396	24	Toy Gun with Jump Ejectinging Magazine, Soft Bullets, Pistol Toys forBirthday Boy Foam Blaster Soft Bullet Play Gun with 1...	This is a generic description for Toy Gun with Jump Ejectinging Magazine, Soft Bullets, Pistol Toys forBirthday Boy Foam Blaster Soft Bullet Play Gun with 1....	31416	17	public/uploads/images/Toy_Gun_with_Jump_Ejectinging_Magazine__Soft_Bullets__Pistol_Toys_forBirthday_Boy_Foam_Blaster_Soft_Bullet_Play_Gun_with_1___.jpg	2025-11-01 17:08:28.118369	2025-11-01 17:08:28.118369	\N
397	11	SEAHELTON Flash Cards for Kids Talking English Words Flash Cards Preschool Electronic Reading Early Talking Flashcards Toy...	This is a generic description for SEAHELTON Flash Cards for Kids Talking English Words Flash Cards Preschool Electronic Reading Early Talking Flashcards Toy....	89573	22	public/uploads/images/SEAHELTON_Flash_Cards_for_Kids_Talking_English_Words_Flash_Cards_Preschool_Electronic_Reading_Early_Talking_Flashcards_Toy___.jpg	2025-11-01 17:08:28.174668	2025-11-01 17:08:28.174668	\N
398	18	Happiesta Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You ...	This is a generic description for Happiesta Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You ....	93313	50	public/uploads/images/Happiesta_Toys_Talking_Cactus_Baby_Toys_for_Kids_Dancing_Cactus_Toys_Can_Sing_Wriggle___Singing_Recording_Repeat_What_You____.jpg	2025-11-01 17:08:28.269338	2025-11-01 17:08:28.269338	\N
399	29	Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You Say Funny ...	This is a generic description for Toys Talking Cactus Baby Toys for Kids Dancing Cactus Toys Can Sing Wriggle & Singing Recording Repeat What You Say Funny ....	86020	32	public/uploads/images/Toys_Talking_Cactus_Baby_Toys_for_Kids_Dancing_Cactus_Toys_Can_Sing_Wriggle___Singing_Recording_Repeat_What_You_Say_Funny____.jpg	2025-11-01 17:08:28.421496	2025-11-01 17:08:28.421496	\N
400	16	VARIETY CANVAS 50 Sheet A5 Sketchbook Set | Top Spiral-Bound Sketchpad for Artists | Sketching and Drawing Acid Free Pape...	This is a generic description for VARIETY CANVAS 50 Sheet A5 Sketchbook Set | Top Spiral-Bound Sketchpad for Artists | Sketching and Drawing Acid Free Pape....	37213	15	public/uploads/images/VARIETY_CANVAS_50_Sheet_A5_Sketchbook_Set___Top_Spiral_Bound_Sketchpad_for_Artists___Sketching_and_Drawing_Acid_Free_Pape___.jpg	2025-11-01 17:08:28.482505	2025-11-01 17:08:28.482505	\N
\.


--
-- Data for Name: stores; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.stores (store_id, user_id, store_name, store_description, store_logo_path, balance, created_at, updated_at) FROM stdin;
1	1	Pinnacle Emporium	Welcome to Pinnacle Emporium, your one-stop shop for all your needs.	public/uploads/images/store_logo_Pinnacle_Emporium.jpg	0	2025-11-01 17:07:25.468815	2025-11-01 17:07:25.468815
2	2	Zenith Mart	Welcome to Zenith Mart, your one-stop shop for all your needs.	public/uploads/images/store_logo_Zenith_Mart.jpg	0	2025-11-01 17:07:26.569725	2025-11-01 17:07:26.569725
3	3	Oasis Outlet	Welcome to Oasis Outlet, your one-stop shop for all your needs.	public/uploads/images/store_logo_Oasis_Outlet.jpg	0	2025-11-01 17:07:27.365863	2025-11-01 17:07:27.365863
4	4	Quantum Bazaar	Welcome to Quantum Bazaar, your one-stop shop for all your needs.	public/uploads/images/store_logo_Quantum_Bazaar.jpg	0	2025-11-01 17:07:27.578982	2025-11-01 17:07:27.578982
5	5	Nexus Retail	Welcome to Nexus Retail, your one-stop shop for all your needs.	public/uploads/images/store_logo_Nexus_Retail.jpg	0	2025-11-01 17:07:27.975239	2025-11-01 17:07:27.975239
6	6	Celestial Corner	Welcome to Celestial Corner, your one-stop shop for all your needs.	public/uploads/images/store_logo_Celestial_Corner.jpg	0	2025-11-01 17:07:28.488481	2025-11-01 17:07:28.488481
7	7	Terra Firma Finds	Welcome to Terra Firma Finds, your one-stop shop for all your needs.	public/uploads/images/store_logo_Terra_Firma_Finds.jpg	0	2025-11-01 17:07:28.680771	2025-11-01 17:07:28.680771
8	8	Elysian Emporium	Welcome to Elysian Emporium, your one-stop shop for all your needs.	public/uploads/images/store_logo_Elysian_Emporium.jpg	0	2025-11-01 17:07:29.088022	2025-11-01 17:07:29.088022
9	9	Apex Market	Welcome to Apex Market, your one-stop shop for all your needs.	public/uploads/images/store_logo_Apex_Market.jpg	0	2025-11-01 17:07:29.287993	2025-11-01 17:07:29.287993
10	10	Radiant Retail	Welcome to Radiant Retail, your one-stop shop for all your needs.	public/uploads/images/store_logo_Radiant_Retail.jpg	0	2025-11-01 17:07:29.485767	2025-11-01 17:07:29.485767
11	11	Sapphire Store	Welcome to Sapphire Store, your one-stop shop for all your needs.	public/uploads/images/store_logo_Sapphire_Store.jpg	0	2025-11-01 17:07:29.905039	2025-11-01 17:07:29.905039
12	12	Golden Goose Goods	Welcome to Golden Goose Goods, your one-stop shop for all your needs.	public/uploads/images/store_logo_Golden_Goose_Goods.jpg	0	2025-11-01 17:07:30.305204	2025-11-01 17:07:30.305204
13	13	Silver Lining Supplies	Welcome to Silver Lining Supplies, your one-stop shop for all your needs.	public/uploads/images/store_logo_Silver_Lining_Supplies.jpg	0	2025-11-01 17:07:30.498976	2025-11-01 17:07:30.498976
14	14	Diamond Deals	Welcome to Diamond Deals, your one-stop shop for all your needs.	public/uploads/images/store_logo_Diamond_Deals.jpg	0	2025-11-01 17:07:30.692683	2025-11-01 17:07:30.692683
15	15	Ruby Retail	Welcome to Ruby Retail, your one-stop shop for all your needs.	public/uploads/images/store_logo_Ruby_Retail.jpg	0	2025-11-01 17:07:30.892347	2025-11-01 17:07:30.892347
16	16	Emerald Emporium	Welcome to Emerald Emporium, your one-stop shop for all your needs.	public/uploads/images/store_logo_Emerald_Emporium.jpg	0	2025-11-01 17:07:31.100962	2025-11-01 17:07:31.100962
17	17	Garnet Goods	Welcome to Garnet Goods, your one-stop shop for all your needs.	public/uploads/images/store_logo_Garnet_Goods.jpg	0	2025-11-01 17:07:31.299846	2025-11-01 17:07:31.299846
18	18	Topaz Treasures	Welcome to Topaz Treasures, your one-stop shop for all your needs.	public/uploads/images/store_logo_Topaz_Treasures.jpg	0	2025-11-01 17:07:31.682102	2025-11-01 17:07:31.682102
19	19	Opal Outlet	Welcome to Opal Outlet, your one-stop shop for all your needs.	public/uploads/images/store_logo_Opal_Outlet.jpg	0	2025-11-01 17:07:31.879315	2025-11-01 17:07:31.879315
20	20	Amethyst Alley	Welcome to Amethyst Alley, your one-stop shop for all your needs.	public/uploads/images/store_logo_Amethyst_Alley.jpg	0	2025-11-01 17:07:32.363552	2025-11-01 17:07:32.363552
21	21	The Gadget Grove	Welcome to The Gadget Grove, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Gadget_Grove.jpg	0	2025-11-01 17:07:32.561194	2025-11-01 17:07:32.561194
22	22	The Fashion Frontier	Welcome to The Fashion Frontier, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Fashion_Frontier.jpg	0	2025-11-01 17:07:33.015944	2025-11-01 17:07:33.015944
23	23	The Book Nook	Welcome to The Book Nook, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Book_Nook.jpg	0	2025-11-01 17:07:33.208818	2025-11-01 17:07:33.208818
24	24	The Sports Spot	Welcome to The Sports Spot, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Sports_Spot.jpg	0	2025-11-01 17:07:33.62396	2025-11-01 17:07:33.62396
25	25	The Pet Pad	Welcome to The Pet Pad, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Pet_Pad.jpg	0	2025-11-01 17:07:34.021576	2025-11-01 17:07:34.021576
26	26	The Health Hub	Welcome to The Health Hub, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Health_Hub.jpg	0	2025-11-01 17:07:34.427632	2025-11-01 17:07:34.427632
27	27	The Beauty Boutique	Welcome to The Beauty Boutique, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Beauty_Boutique.jpg	0	2025-11-01 17:07:37.864247	2025-11-01 17:07:37.864247
28	28	The Home Haven	Welcome to The Home Haven, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Home_Haven.jpg	0	2025-11-01 17:07:41.140834	2025-11-01 17:07:41.140834
29	29	The Toy Trove	Welcome to The Toy Trove, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Toy_Trove.jpg	0	2025-11-01 17:07:41.569552	2025-11-01 17:07:41.569552
30	30	The Auto Annex	Welcome to The Auto Annex, your one-stop shop for all your needs.	public/uploads/images/store_logo_The_Auto_Annex.jpg	0	2025-11-01 17:07:42.590475	2025-11-01 17:07:42.590475
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: nimons_user
--

COPY public.users (user_id, email, password, role, name, address, balance, created_at, updated_at) FROM stdin;
1	seller0@example.com	$2y$10$0zN5nB26YcsgDV0bZ.lTV.jdBEDNBt7hrEvDaoHedlqVaBXUZiW6.	SELLER	Seller 0	Address 0	0	2025-11-01 17:07:25.180025	2025-11-01 17:07:25.180025
2	seller1@example.com	$2y$10$gqu92G.6UlbwtLaQUCwtK.je4/Zlcaqds5Ec3OXzIDsdeDcLHTfOq	SELLER	Seller 1	Address 1	0	2025-11-01 17:07:25.571815	2025-11-01 17:07:25.571815
3	seller2@example.com	$2y$10$KNZC1WYKx9nVQYc2gNfRt.7ilutLa1XwXr3Sizs5//CjuCRtmErE2	SELLER	Seller 2	Address 2	0	2025-11-01 17:07:26.667192	2025-11-01 17:07:26.667192
4	seller3@example.com	$2y$10$2ac8BCOZT6c0yoPgdQbDr.8HDQNT4tLvsQUS2jUXCoH55Hjn/pmKq	SELLER	Seller 3	Address 3	0	2025-11-01 17:07:27.46286	2025-11-01 17:07:27.46286
5	seller4@example.com	$2y$10$iGoNiQLTYqhdD2qFmRkixuBVz0JjjNgyTPSW.ZZUOAdxBi1ESSPyC	SELLER	Seller 4	Address 4	0	2025-11-01 17:07:27.676638	2025-11-01 17:07:27.676638
6	seller5@example.com	$2y$10$PKCu5/h77q15Nf3KnpQOIOBd35dOlu5hvFbdbOUvKoQ.NESTEf4Zm	SELLER	Seller 5	Address 5	0	2025-11-01 17:07:28.073563	2025-11-01 17:07:28.073563
7	seller6@example.com	$2y$10$zDvgr4cwTtntdEZnKXbQI.qUkmtkPboGESQIUWCpGoN8FhFI/OrkK	SELLER	Seller 6	Address 6	0	2025-11-01 17:07:28.586123	2025-11-01 17:07:28.586123
8	seller7@example.com	$2y$10$wewANXqEonOzuSC1r5DnguG/tQ/Kldt0Q3frjI8qblIFEoAk4R6KG	SELLER	Seller 7	Address 7	0	2025-11-01 17:07:28.779766	2025-11-01 17:07:28.779766
9	seller8@example.com	$2y$10$YIOo7SuFfHaAhEdgLBG.OOqjZXuhn52YsdBy34XZVL4diq6FrkjQa	SELLER	Seller 8	Address 8	0	2025-11-01 17:07:29.188513	2025-11-01 17:07:29.188513
10	seller9@example.com	$2y$10$HrMbpVMHAPfzWg/N0jxH2u0JQZx918ieQbyYugk0jrXEn0yYDd4yC	SELLER	Seller 9	Address 9	0	2025-11-01 17:07:29.385554	2025-11-01 17:07:29.385554
11	seller10@example.com	$2y$10$/nzQlD.ORWaoefNFxxSbJOGMdrq/6wwRNADKhN8.GwDFNk/wtKTdG	SELLER	Seller 10	Address 10	0	2025-11-01 17:07:29.585351	2025-11-01 17:07:29.585351
12	seller11@example.com	$2y$10$MfLpcFhGZuZqWNXuZz8n0.gN9ZfpLP6cyRhqckCxTbSzF.4zNsqum	SELLER	Seller 11	Address 11	0	2025-11-01 17:07:30.007691	2025-11-01 17:07:30.007691
13	seller12@example.com	$2y$10$05Zsa3Zby3CEocxsD/AFtO3.2zUgqBrV5R8atNyI/ljgWolK4EmQy	SELLER	Seller 12	Address 12	0	2025-11-01 17:07:30.404489	2025-11-01 17:07:30.404489
14	seller13@example.com	$2y$10$jizTEY6baqXl5kmyMFhWR.DSMXdjrbcSIrglmaU.fDKT0kJz5r5UO	SELLER	Seller 13	Address 13	0	2025-11-01 17:07:30.59835	2025-11-01 17:07:30.59835
15	seller14@example.com	$2y$10$iAYhXpi1HH7F.VMtGGVJXelq5bRjTYTX2Gbffal.AqRq/asHl7O5a	SELLER	Seller 14	Address 14	0	2025-11-01 17:07:30.795478	2025-11-01 17:07:30.795478
16	seller15@example.com	$2y$10$G2OXEmYozipNiy8a.WfLR.TLvPcJ/AExzqLz2jReKLW5w3mLCDEtm	SELLER	Seller 15	Address 15	0	2025-11-01 17:07:30.995546	2025-11-01 17:07:30.995546
17	seller16@example.com	$2y$10$dpXn/tvaAZM/89eAzAxy5uALqUY.XgmapTi4ib2SqqWwHXspoQAsW	SELLER	Seller 16	Address 16	0	2025-11-01 17:07:31.201625	2025-11-01 17:07:31.201625
18	seller17@example.com	$2y$10$ikLoT12ekfo1p4UXsi.T5.8MdwAYe8/E.UzIW/5gHIoMGttnL8eby	SELLER	Seller 17	Address 17	0	2025-11-01 17:07:31.400564	2025-11-01 17:07:31.400564
19	seller18@example.com	$2y$10$/XvVr1FGt/9dKIdZ/cmR1e9OD2FFeBfEMnOfmBQGW6ytBsmrhMjf6	SELLER	Seller 18	Address 18	0	2025-11-01 17:07:31.783208	2025-11-01 17:07:31.783208
20	seller19@example.com	$2y$10$77VKt0myOcSSCpFu89gwVew/gCQXTHHPIaiqPHk9GXBhV.G4Ne5jC	SELLER	Seller 19	Address 19	0	2025-11-01 17:07:31.982227	2025-11-01 17:07:31.982227
21	seller20@example.com	$2y$10$gXZhnyqsdKswUVRInSkF6e0vD9nNyPNSkWrncCmDNVy1o/PiO5ZhC	SELLER	Seller 20	Address 20	0	2025-11-01 17:07:32.46322	2025-11-01 17:07:32.46322
22	seller21@example.com	$2y$10$0TxcDArnbY4l6jgGqaEP4uJOKMiLWNZlRSSEHbbLxdW8dWFNqyONu	SELLER	Seller 21	Address 21	0	2025-11-01 17:07:32.659991	2025-11-01 17:07:32.659991
23	seller22@example.com	$2y$10$6gmM0vTL7VykuB9q6nhWG.2c7jQYdc8TcnU8BZK5Kt2aYw.WRXFaO	SELLER	Seller 22	Address 22	0	2025-11-01 17:07:33.115166	2025-11-01 17:07:33.115166
24	seller23@example.com	$2y$10$o2jE9ro4k/D7YkfsFv5OjOwFAw6jcO32Zb5YqY3lhLRkyWl5ch2l2	SELLER	Seller 23	Address 23	0	2025-11-01 17:07:33.306491	2025-11-01 17:07:33.306491
25	seller24@example.com	$2y$10$nMSvindaxTkbYtrvfWp9S.iR3fHuiVSdjoQc24C1P.CqT6et8ndba	SELLER	Seller 24	Address 24	0	2025-11-01 17:07:33.724047	2025-11-01 17:07:33.724047
26	seller25@example.com	$2y$10$nhOR49k6rE4JNUnU6tESh.nHUCxH1bJ14mEMKq9JfB7tH.f4.XmKm	SELLER	Seller 25	Address 25	0	2025-11-01 17:07:34.122242	2025-11-01 17:07:34.122242
27	seller26@example.com	$2y$10$4/tr6ob.bJJItfWC8Z.5iuoEiOdUkqWSx7ELQnuFR8SdQkDICbPVC	SELLER	Seller 26	Address 26	0	2025-11-01 17:07:34.527035	2025-11-01 17:07:34.527035
28	seller27@example.com	$2y$10$heAz.rVaKujpq3FIM5Tsv.Bhmb0mW2krpctIWGs6SeGCDCSUk7b0i	SELLER	Seller 27	Address 27	0	2025-11-01 17:07:37.961405	2025-11-01 17:07:37.961405
29	seller28@example.com	$2y$10$RrVB.ABF306oxEaVHpeUleojJKYek7h8lu5pOPPbffGeaccXAQLDy	SELLER	Seller 28	Address 28	0	2025-11-01 17:07:41.237671	2025-11-01 17:07:41.237671
30	seller29@example.com	$2y$10$u9EzSBEd8M0MD1AD4oQK7egockb9B4zoO7PgMQvIVIjzSEPWtgVAS	SELLER	Seller 29	Address 29	0	2025-11-01 17:07:41.668083	2025-11-01 17:07:41.668083
\.


--
-- Name: cart_items_cart_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.cart_items_cart_item_id_seq', 1, false);


--
-- Name: categories_category_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.categories_category_id_seq', 20, true);


--
-- Name: order_items_order_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.order_items_order_item_id_seq', 1, false);


--
-- Name: orders_order_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.orders_order_id_seq', 1, false);


--
-- Name: products_product_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.products_product_id_seq', 400, true);


--
-- Name: stores_store_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.stores_store_id_seq', 30, true);


--
-- Name: users_user_id_seq; Type: SEQUENCE SET; Schema: public; Owner: nimons_user
--

SELECT pg_catalog.setval('public.users_user_id_seq', 30, true);


--
-- Name: cart_items cart_items_buyer_id_product_id_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_buyer_id_product_id_key UNIQUE (buyer_id, product_id);


--
-- Name: cart_items cart_items_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_pkey PRIMARY KEY (cart_item_id);


--
-- Name: categories categories_name_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_name_key UNIQUE (name);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (category_id);


--
-- Name: category_item category_item_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.category_item
    ADD CONSTRAINT category_item_pkey PRIMARY KEY (category_id, product_id);


--
-- Name: order_items order_items_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_pkey PRIMARY KEY (order_item_id);


--
-- Name: orders orders_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_pkey PRIMARY KEY (order_id);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (product_id);


--
-- Name: stores stores_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_pkey PRIMARY KEY (store_id);


--
-- Name: stores stores_store_name_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_store_name_key UNIQUE (store_name);


--
-- Name: stores stores_user_id_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_user_id_key UNIQUE (user_id);


--
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (user_id);


--
-- Name: cart_items cart_items_buyer_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_buyer_id_fkey FOREIGN KEY (buyer_id) REFERENCES public.users(user_id) ON DELETE CASCADE;


--
-- Name: cart_items cart_items_product_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.cart_items
    ADD CONSTRAINT cart_items_product_id_fkey FOREIGN KEY (product_id) REFERENCES public.products(product_id) ON DELETE CASCADE;


--
-- Name: category_item category_item_category_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.category_item
    ADD CONSTRAINT category_item_category_id_fkey FOREIGN KEY (category_id) REFERENCES public.categories(category_id) ON DELETE CASCADE;


--
-- Name: category_item category_item_product_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.category_item
    ADD CONSTRAINT category_item_product_id_fkey FOREIGN KEY (product_id) REFERENCES public.products(product_id) ON DELETE CASCADE;


--
-- Name: order_items order_items_order_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_order_id_fkey FOREIGN KEY (order_id) REFERENCES public.orders(order_id) ON DELETE CASCADE;


--
-- Name: order_items order_items_product_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_product_id_fkey FOREIGN KEY (product_id) REFERENCES public.products(product_id) ON DELETE SET NULL;


--
-- Name: orders orders_buyer_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_buyer_id_fkey FOREIGN KEY (buyer_id) REFERENCES public.users(user_id) ON DELETE SET NULL;


--
-- Name: orders orders_store_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_store_id_fkey FOREIGN KEY (store_id) REFERENCES public.stores(store_id) ON DELETE SET NULL;


--
-- Name: products products_store_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_store_id_fkey FOREIGN KEY (store_id) REFERENCES public.stores(store_id) ON DELETE CASCADE;


--
-- Name: stores stores_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: nimons_user
--

ALTER TABLE ONLY public.stores
    ADD CONSTRAINT stores_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(user_id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict KqiDbcdQhqfpfPPHyaoGZiBIsBkiXIg0l1ZD7Ars3pXrK7B7ebdIDuSaoqdj7Jm

